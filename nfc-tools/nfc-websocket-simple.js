const WebSocket = require('ws');
const chalk = require('chalk');

const PORT = 3001;
const wss = new WebSocket.Server({ port: PORT });

console.log(chalk.blue.bold('\n🔌 NFC WebSocket Server\n'));
console.log(chalk.green(`✓ Server running on ws://localhost:${PORT}`));
console.log(chalk.gray('Waiting for connections...\n'));

let scannerConnected = false;
let webClients = [];

wss.on('connection', (ws, req) => {
    const clientType = req.url === '/scanner' ? 'scanner' : 'web';
    
    if (clientType === 'scanner') {
        scannerConnected = true;
        console.log(chalk.green('✓ Scanner connected'));
        
        // Notify all web clients that scanner is ready
        webClients.forEach(client => {
            if (client.readyState === WebSocket.OPEN) {
                client.send(JSON.stringify({
                    type: 'scanner_status',
                    connected: true
                }));
            }
        });
    } else {
        webClients.push(ws);
        console.log(chalk.cyan(`✓ Web client connected (${webClients.length} total)`));
        
        // Send current scanner status to new client
        ws.send(JSON.stringify({
            type: 'scanner_status',
            connected: scannerConnected
        }));
    }

    ws.on('message', (message) => {
        try {
            console.log(chalk.gray(`Raw message received: ${message}`));
            const data = JSON.parse(message);
            console.log(chalk.gray(`Parsed data:`, data));
            
            if (data.type === 'tag_scanned') {
                console.log(chalk.yellow(`📱 Tag scanned: ${data.data.tag_uid}`));
                console.log(chalk.yellow(`Broadcasting to ${webClients.length} web clients...`));
                
                // Broadcast to all web clients
                let sent = 0;
                webClients.forEach(client => {
                    if (client.readyState === WebSocket.OPEN) {
                        client.send(JSON.stringify({
                            type: 'tag_scanned',
                            data: data.data
                        }));
                        sent++;
                    }
                });
                console.log(chalk.green(`✓ Broadcasted to ${sent} clients`));
            }
        } catch (error) {
            console.error(chalk.red('Error parsing message:'), error.message);
        }
    });

    ws.on('close', () => {
        if (clientType === 'scanner') {
            scannerConnected = false;
            console.log(chalk.red('✗ Scanner disconnected'));
            
            // Notify all web clients
            webClients.forEach(client => {
                if (client.readyState === WebSocket.OPEN) {
                    client.send(JSON.stringify({
                        type: 'scanner_status',
                        connected: false
                    }));
                }
            });
        } else {
            webClients = webClients.filter(client => client !== ws);
            console.log(chalk.cyan(`✗ Web client disconnected (${webClients.length} remaining)`));
        }
    });

    ws.on('error', (error) => {
        console.error(chalk.red('WebSocket error:'), error.message);
    });
});

process.on('SIGINT', () => {
    console.log(chalk.yellow('\n\n👋 Shutting down server...'));
    wss.close(() => {
        console.log(chalk.gray('Server closed'));
        process.exit(0);
    });
});
