# LifeTag NFC Scanner

Node.js utility for scanning NFC tags at the patient check-in kiosk.

## Prerequisites

### Hardware
- **USB NFC Reader** (ACR122U recommended - ~$40)
  - [Amazon](https://www.amazon.com/s?k=ACR122U)
  - [AliExpress](https://www.aliexpress.com/w/wholesale-acr122u.html)
  
### Drivers (Windows)
1. Download ACR122U drivers from [ACS website](https://www.acs.com.hk/en/driver/3/acr122u-usb-nfc-reader/)
2. Install and restart computer
3. Verify in Device Manager under "Smart card readers"

### Drivers (Mac/Linux)
```bash
# macOS
brew install libusb

# Ubuntu/Debian
sudo apt-get install libusb-1.0-0-dev libnfc-bin

# Fedora
sudo dnf install libusb-devel libnfc
```

## Installation

```bash
cd nfc-tools
npm install
```

## Usage

### Start NFC Scanner for Kiosk

```bash
npm run scan
```

**Features:**
- Continuously scan NFC tags
- Auto-triggers check-in interface
- Display patient information
- Real-time kiosk integration

**Use Case:**
- Patient check-in at reception kiosk
- Walk-in patient logging
- Quick access to patient records

## Supported NFC Tag Types

✅ **Recommended:**
- NTAG213 (144 bytes usable)
- NTAG215 (504 bytes usable)
- NTAG216 (888 bytes usable)

✅ **Also Works:**
- MIFARE Classic 1K
- MIFARE Ultralight

## Kiosk Workflow

### Patient Check-In with NFC Tag

1. **Staff runs scanner:**
   ```bash
   cd nfc-tools
   npm run scan
   ```

2. **Patient taps NFC tag** on reader

3. **Kiosk automatically shows:**
   - Patient name, photo, info
   - Today's appointments
   - Check-in button
   - Walk-in button

4. **Staff clicks button** to complete check-in

5. **System logs visit** and updates appointment status

## Troubleshooting

### "No NFC reader detected"
- Check USB connection
- Install drivers (see Prerequisites)
- Try different USB port
- Restart computer

### "Read error"
- Tag might be too far from reader (optimal: 0-4cm)
- Tag might be damaged
- Remove metal objects nearby

### "Module not found: nfc-pcsc"
```bash
npm install
# If still fails:
npm install --build-from-source
```

## Recommended Tags for Purchase

**Production (Wristbands):**
- Medical-grade NFC wristbands: $1-3 each
- Waterproof, latex-free
- NTAG213/215/216

**ID Cards:**
- NFC PVC cards (ISO size): $1-2 each
- Printable surface
- NTAG213/215/216

## License

MIT
