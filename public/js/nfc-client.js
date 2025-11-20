// NFC WebSocket Client for Laravel Blade Views
// Include this in your admin layout

class NFCClient {
    constructor(serverUrl = 'ws://localhost:3001') {
        this.serverUrl = serverUrl;
        this.ws = null;
        this.connected = false;
        this.readerConnected = false;
        this.callbacks = {};
        this.reconnectAttempts = 0;
        this.maxReconnectAttempts = 5;
        this.reconnectDelay = 3000;
        
        this.connect();
    }

    connect() {
        try {
            this.ws = new WebSocket(this.serverUrl);
            
            this.ws.onopen = () => {
                this.connected = true;
                this.reconnectAttempts = 0;
                console.log('✓ Connected to NFC server');
                this.trigger('connected');
            };

            this.ws.onmessage = (event) => {
                try {
                    const data = JSON.parse(event.data);
                    this.handleMessage(data);
                } catch (error) {
                    console.error('Failed to parse message:', error);
                }
            };

            this.ws.onerror = (error) => {
                console.error('WebSocket error:', error);
                this.trigger('error', { message: 'Connection error' });
            };

            this.ws.onclose = () => {
                this.connected = false;
                this.readerConnected = false;
                console.log('Disconnected from NFC server');
                this.trigger('disconnected');
                this.attemptReconnect();
            };

        } catch (error) {
            console.error('Failed to connect to NFC server:', error);
            this.attemptReconnect();
        }
    }

    attemptReconnect() {
        if (this.reconnectAttempts < this.maxReconnectAttempts) {
            this.reconnectAttempts++;
            console.log(`Reconnecting... (${this.reconnectAttempts}/${this.maxReconnectAttempts})`);
            setTimeout(() => this.connect(), this.reconnectDelay);
        } else {
            console.error('Max reconnection attempts reached');
            this.trigger('reconnect_failed');
        }
    }

    handleMessage(data) {
        console.log('📥 NFC Server:', data.type, data);

        switch (data.type) {
            case 'reader_status':
                this.readerConnected = data.connected;
                this.trigger('reader_status', data);
                break;
            case 'waiting_for_tag':
                this.trigger('waiting_for_tag', data);
                break;
            case 'tag_detected':
                this.trigger('tag_detected', data);
                break;
            case 'write_status':
                if (data.success) {
                    this.trigger('write_success', data);
                } else {
                    this.trigger('write_error', data);
                }
                break;
            case 'read_status':
                if (data.success) {
                    this.trigger('read_success', data);
                    this.trigger('read_status', data);
                } else {
                    this.trigger('read_error', data);
                    this.trigger('read_status', data);
                }
                break;
            case 'write_success':
                this.trigger('write_success', data);
                break;
            case 'write_error':
                this.trigger('write_error', data);
                break;
            case 'read_success':
                this.trigger('read_success', data);
                break;
            case 'error':
                this.trigger('error', data);
                break;
        }
    }

    writeTag(uid) {
        if (!this.connected) {
            throw new Error('Not connected to NFC server');
        }
        if (!this.readerConnected) {
            throw new Error('NFC reader not connected');
        }

        this.send({
            type: 'write_tag',
            uid: uid
        });
    }

    readTag() {
        if (!this.connected) {
            throw new Error('Not connected to NFC server');
        }
        if (!this.readerConnected) {
            throw new Error('NFC reader not connected');
        }

        this.send({
            type: 'read_tag'
        });
    }

    checkReader() {
        if (!this.connected) {
            throw new Error('Not connected to NFC server');
        }

        this.send({
            type: 'check_reader'
        });
    }

    send(data) {
        if (this.ws && this.ws.readyState === WebSocket.OPEN) {
            this.ws.send(JSON.stringify(data));
        } else {
            throw new Error('WebSocket is not open');
        }
    }

    on(event, callback) {
        if (!this.callbacks[event]) {
            this.callbacks[event] = [];
        }
        this.callbacks[event].push(callback);
    }

    off(event, callback) {
        if (this.callbacks[event]) {
            this.callbacks[event] = this.callbacks[event].filter(cb => cb !== callback);
        }
    }

    trigger(event, data) {
        if (this.callbacks[event]) {
            this.callbacks[event].forEach(callback => callback(data));
        }
    }

    disconnect() {
        if (this.ws) {
            this.ws.close();
        }
    }

    isConnected() {
        return this.connected;
    }

    isReaderConnected() {
        return this.readerConnected;
    }
}

// Export for use in modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = NFCClient;
}
