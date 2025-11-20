# 🚀 LifeTag Kiosk - Quick Start

## Start Everything At Once

Just double-click:

```
start-kiosk.bat
```

This will automatically open 2 windows:
1. **Laravel Server** (http://localhost:8000)
2. **NFC Scanner** (listening for tags)

## What Happens

✅ Laravel starts on port 8000  
✅ NFC scanner starts and waits for tags  
✅ Kiosk is ready at: http://localhost:8000/admin/kiosk  

## Usage

1. Double-click `start-kiosk.bat`
2. Wait for both windows to finish loading (~5 seconds)
3. Open browser to: `http://localhost:8000/admin/kiosk`
4. Patients can now tap their NFC tags!

## Visual Feedback

When someone scans:
- 🟢 Scanner indicator flashes green
- 📋 Patient name appears in "Recent Check-Ins" ticker
- 👤 Full patient info displays on screen
- ✅ Staff can click "Check In" or "Walk-In"

## Stopping Everything

Just close both terminal windows (Laravel + NFC Scanner)

Or press `Ctrl+C` in each window

## Troubleshooting

**"NFC Scanner not starting"**
- Make sure NFC reader is plugged in
- Check drivers are installed
- Try running manually: `cd nfc-tools && npm start`

**"Port 8000 already in use"**
- Another Laravel instance is running
- Close it or use: `php artisan serve --port=8001`

**"Browser shows login page"**
- You need to login first as admin/staff
- Then navigate to /admin/kiosk
