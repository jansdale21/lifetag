import 'dotenv/config';
import axios from 'axios';
import chalk from 'chalk';

const API_URL = process.env.APP_URL || 'http://localhost:8000';
const API_TOKEN = process.env.NFC_API_TOKEN;

console.log(chalk.blue.bold('\n🔍 LifeTag NFC Scanner (Simulation Mode)\n'));

if (!API_TOKEN) {
    console.log(chalk.red('❌ Error: NFC_API_TOKEN not set in .env file\n'));
    process.exit(1);
}

const axiosInstance = axios.create({
    baseURL: API_URL,
    headers: {
        'Authorization': `Bearer ${API_TOKEN}`,
        'Accept': 'application/json'
    }
});

console.log(chalk.yellow('⚠️  This is a simulation mode for testing the API.'));
console.log(chalk.gray('For real NFC scanning, use the web interface "Simulate Scan" button.\n'));

// Scan a specific tag UID
const uidToScan = process.argv[2];

if (!uidToScan) {
    console.log(chalk.gray('Usage: npm run scan <TAG_UID>'));
    console.log(chalk.gray('Example: npm run scan NFC-A1B2C3D4E5F6\n'));
    process.exit(0);
}

async function scanTag(uid) {
    try {
        console.log(chalk.cyan('═'.repeat(60)));
        console.log(chalk.white.bold(`📡 Scanning Tag: ${uid}\n`));

        // Get tag info
        const tagResponse = await axiosInstance.get(`/api/nfc-tags/${uid}`);
        const tag = tagResponse.data;

        console.log(chalk.green(`✓ Tag Found: ${chalk.bold(tag.tag_uid)}`));
        console.log(chalk.gray(`   Status: ${tag.is_active ? chalk.green('Active') : chalk.red('Inactive')}`));

        if (tag.patient) {
            const p = tag.patient;
            console.log(chalk.blue.bold(`\n👤 Patient Information:`));
            console.log(chalk.white(`   Name: ${p.first_name} ${p.last_name}`));
            console.log(chalk.gray(`   DOB: ${p.date_of_birth}`));
            console.log(chalk.gray(`   Gender: ${p.gender}`));
            if (p.contact_number) {
                console.log(chalk.gray(`   Contact: ${p.contact_number}`));
            }
        } else {
            console.log(chalk.yellow('\n⚠️  Tag Status: Unassigned'));
        }

        // Log the scan
        await axiosInstance.post(`/api/nfc-tags/${uid}/scan`);
        console.log(chalk.green('\n✓ Scan logged successfully'));

        console.log(chalk.cyan('═'.repeat(60) + '\n'));

    } catch (error) {
        if (error.response?.status === 404) {
            console.log(chalk.red(`\n❌ Tag "${uid}" not found in database`));
        } else if (error.response?.status === 401) {
            console.log(chalk.red('\n❌ Authentication failed. Check your API_TOKEN'));
        } else {
            console.log(chalk.red(`\n❌ Error: ${error.response?.data?.message || error.message}`));
        }
        console.log(chalk.cyan('═'.repeat(60) + '\n'));
    }
}

scanTag(uidToScan);
