require('dotenv').config({ path: '../.env' });

const { NFC } = require('nfc-pcsc');
const axios = require('axios');
const WebSocket = require('ws');
const chalk = require('chalk');
const fs = require('fs');
const path = require('path');

const API_URL = process.env.APP_URL || 'http://localhost:8000';
const API_TOKEN = process.env.NFC_API_TOKEN;
const STATUS_FILE = path.join(__dirname, '../storage/app/nfc-scanner-status.json');
const WEBSOCKET_URL = 'ws://localhost:3001/scanner';

let ws = null;
let reconnectInterval = null;

const nfc = new NFC();

console.log(chalk.blue.bold('\n🏥 LifeTag Patient Check-In Kiosk Scanner\n'));
console.log(chalk.gray('Waiting for NFC reader...'));

if (!API_TOKEN) {
    console.log(chalk.red('❌ Error: NFC_API_TOKEN not set in .env file'));
    console.log(chalk.gray('Please add NFC_API_TOKEN to your .env file\n'));
    process.exit(1);
}

// Keep track of last scan globally
let lastScanData = null;

// Update status file periodically to show scanner is running
function updateStatusFile(lastScan = null) {
    // If a scan is provided, update the global last scan
    if (lastScan) {
        lastScanData = lastScan;
    }
    
    const status = {
        running: true,
        timestamp: new Date().toISOString(),
        last_scan: lastScanData
    };
    
    try {
        const dir = path.dirname(STATUS_FILE);
        if (!fs.existsSync(dir)) {
            fs.mkdirSync(dir, { recursive: true });
        }
        fs.writeFileSync(STATUS_FILE, JSON.stringify(status, null, 2));
    } catch (error) {
        console.error(chalk.red(`Failed to write status file: ${error.message}`));
    }
}

// Update status every 3 seconds to show scanner is alive
setInterval(() => updateStatusFile(), 3000);

const axiosInstance = axios.create({
    baseURL: API_URL,
    headers: {
        'Authorization': `Bearer ${API_TOKEN}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
    }
});

// WebSocket connection management
function connectWebSocket() {
    console.log(chalk.gray('Connecting to WebSocket server...'));
    
    ws = new WebSocket(WEBSOCKET_URL);
    
    ws.on('open', () => {
        console.log(chalk.green('✓ Connected to WebSocket server'));
        if (reconnectInterval) {
            clearInterval(reconnectInterval);
            reconnectInterval = null;
        }
    });
    
    ws.on('error', (error) => {
        console.log(chalk.yellow('⚠️ WebSocket connection error (server may not be running yet)'));
    });
    
    ws.on('close', () => {
        console.log(chalk.yellow('⚠️ WebSocket disconnected, will retry...'));
        ws = null;
        
        if (!reconnectInterval) {
            reconnectInterval = setInterval(() => {
                if (!ws || ws.readyState === WebSocket.CLOSED) {
                    connectWebSocket();
                }
            }, 5000);
        }
    });
}

// Connect on startup
connectWebSocket();

nfc.on('reader', reader => {
    console.log(chalk.green(`✓ NFC Reader: ${reader.reader.name}`));
    console.log(chalk.yellow('📡 Ready for scanning!'));
    console.log(chalk.gray('Waiting for NFC tag scan...\n'));

    reader.on('card', async card => {
        console.log(chalk.cyan('═'.repeat(60)));
        console.log(chalk.white.bold(`� NFC Tag Detected at ${new Date().toLocaleTimeString()}`));
        console.log(chalk.gray(`   Card Type: ${card.type || 'Unknown'}`));
        console.log(chalk.gray(`   Hardware UID: ${card.uid}`));

        let uid = null;

        try {
            // Try to read data from the tag
            // For ISO 14443-4 tags, we'll just use the hardware UID
            try {
                const data = await reader.read(4, 16);
                uid = data.toString('utf8').replace(/\0/g, '').trim();
                
                if (!uid || !uid.startsWith('NFC-')) {
                    console.log(chalk.yellow('⚠️  Tag not programmed with LifeTag UID'));
                    console.log(chalk.blue('💡 Using hardware UID instead'));
                    uid = `NFC-${card.uid}`;
                }
            } catch (readError) {
                // If read fails (ISO 14443-4 or other incompatible tags), use hardware UID
                console.log(chalk.yellow('⚠️  Cannot read tag data (may be ISO 14443-4 or protected)'));
                console.log(chalk.blue('💡 Using hardware UID instead'));
                uid = `NFC-${card.uid}`;
            }

            console.log(chalk.green(`✓ Tag UID: ${chalk.bold(uid)}`));

            const scanData = {
                uid: uid,
                timestamp: new Date().toISOString(),
                hardware_uid: card.uid,
                card_type: card.type || 'Unknown'
            };

            // Update status file with scanned tag
            updateStatusFile(scanData);

            // Send scan to WebSocket server for real-time notification
            if (ws && ws.readyState === WebSocket.OPEN) {
                try {
                    ws.send(JSON.stringify({
                        type: 'tag_scanned',
                        data: {
                            tag_uid: uid,
                            hardware_uid: card.uid,
                            card_type: card.type || 'Unknown',
                            timestamp: new Date().toISOString()
                        }
                    }));
                    console.log(chalk.gray('   ✓ Scan sent to WebSocket server'));
                } catch (wsError) {
                    console.log(chalk.yellow('   ⚠️  Failed to send to WebSocket'));
                    console.log(chalk.gray(`   Error: ${wsError.message}`));
                }
            } else {
                console.log(chalk.yellow('   ⚠️  WebSocket not connected'));
            }

            // Process scan through kiosk endpoint
            try {
                const response = await axiosInstance.post('/admin/nfc-scan/process', {
                    tag_uid: uid
                });

                const data = response.data;
                
                if (data.success && data.patient) {
                    const p = data.patient;
                    console.log(chalk.blue.bold(`\n👤 Patient Check-In:`));
                    console.log(chalk.white(`   Name: ${p.name}`));
                    console.log(chalk.gray(`   Age: ${p.age} years old (DOB: ${p.date_of_birth})`));
                    console.log(chalk.gray(`   Gender: ${p.gender}`));
                    console.log(chalk.gray(`   Contact: ${p.contact_number}`));
                    
                    if (data.appointments && data.appointments.length > 0) {
                        console.log(chalk.green(`\n✓ ${data.appointments.length} appointment(s) today:`));
                        data.appointments.forEach(apt => {
                            console.log(chalk.gray(`   - ${apt.time}: ${apt.reason || 'General consultation'}`));
                        });
                    } else {
                        console.log(chalk.yellow('\n⚠️  No scheduled appointments today'));
                    }
                    
                    console.log(chalk.green.bold('\n✅ KIOSK INTERFACE TRIGGERED'));
                    console.log(chalk.gray('   Staff can now check in the patient on screen'));
                } else {
                    console.log(chalk.red(`\n❌ ${data.message || 'Failed to process scan'}`));
                }

            } catch (apiError) {
                if (apiError.response?.status === 404) {
                    console.log(chalk.yellow('\n⚠️  Tag not found in system'));
                    console.log(chalk.gray('   Please register this tag in admin panel first'));
                } else if (apiError.response?.status === 403) {
                    console.log(chalk.red('\n❌ Tag is inactive'));
                    console.log(chalk.gray('   Please activate tag in admin panel'));
                } else if (apiError.response?.status === 401) {
                    console.log(chalk.red('\n❌ Authentication failed'));
                    console.log(chalk.gray('   Check NFC_API_TOKEN in .env file'));
                } else {
                    console.log(chalk.red(`\n❌ API Error: ${apiError.response?.data?.message || apiError.message}`));
                }
            }

        } catch (error) {
            console.error(chalk.red(`❌ Read error: ${error.message}`));
        }

        console.log(chalk.cyan('═'.repeat(60)) + '\n');
        console.log(chalk.gray('Waiting for next scan...'));
    });

    reader.on('error', err => {
        // Ignore ISO 14443-4 AID errors as we handle them in the card event
        if (err.message && err.message.includes('AID was not set')) {
            return;
        }
        console.error(chalk.red(`❌ Reader error: ${err.message}`));
    });
});

nfc.on('error', err => {
    // Ignore ISO 14443-4 AID errors as we handle them in the card event
    if (err.message && err.message.includes('AID was not set')) {
        return;
    }
    console.error(chalk.red(`❌ NFC error: ${err.message}`));
});

function calculateAge(dob) {
    const birthDate = new Date(dob);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;
}

process.on('SIGINT', () => {
    console.log(chalk.yellow('\n\n👋 Shutting down scanner...'));
    
    // Clean up status file
    try {
        if (fs.existsSync(STATUS_FILE)) {
            fs.unlinkSync(STATUS_FILE);
        }
    } catch (error) {
        console.error(chalk.red(`Failed to clean up status file: ${error.message}`));
    }
    
    nfc.close();
    process.exit(0);
});
