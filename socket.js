// socket.js
require('dotenv').config();
const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const axios = require('axios');
const cors = require('cors');

const PORT = process.env.SOCKET_PORT || 6001;
const API_BASE = process.env.API_BASE || 'http://localhost:8000'; // Your Laravel base URL (no trailing slash)
const CLIENT_ORIGIN = process.env.CLIENT_ORIGIN || '*'; // e.g. http://localhost:3000

const app = express();
app.use(cors({ origin: CLIENT_ORIGIN, credentials: true }));

const server = http.createServer(app);

const io = new Server(server, {
    cors: {
        origin: CLIENT_ORIGIN,
        methods: ['GET', 'POST', 'PATCH'],
        credentials: true
    }
});

async function getMe(token) {
    try {
        const res = await axios.get(`${API_BASE}/api/me`, {
            headers: { Authorization: `Bearer ${token}` }
        });
        return res.data;
    } catch (e) {
        return null;
    }
}

async function saveMessage(token, payload) {
    const res = await axios.post(`${API_BASE}/api/messages`, payload, {
        headers: { Authorization: `Bearer ${token}` }
    });
    return res.data; // saved message (JSON)
}

io.on('connection', async (socket) => {
    // Token can come via socket.io "auth" or query string
    const token = socket.handshake.auth?.token || socket.handshake.query?.token;

    if (!token) {
        socket.emit('auth:error', { message: 'Missing Bearer token' });
        return socket.disconnect(true);
    }

    const me = await getMe(token);
    if (!me || !me.id) {
        socket.emit('auth:error', { message: 'Invalid token' });
        return socket.disconnect(true);
    }

    // Attach to socket
    socket.data.user = me;
    socket.data.token = token;

    // Join personal room for direct messages
    const myRoom = `user:${me.id}`;
    socket.join(myRoom);

    // Let client know it’s ready
    socket.emit('ready', { user: { id: me.id, name: me.name } });

    // Send a message: { receiver_id, body, meta? }
    socket.on('message:send', async (data, ack) => {
        try {
            if (!data?.receiver_id || !data?.body) {
                throw new Error('receiver_id and body are required');
            }

            const saved = await saveMessage(token, {
                receiver_id: data.receiver_id,
                body: data.body,
                meta: data.meta || null
            });

            // Emit to both sender and receiver
            io.to(`user:${saved.sender_id}`).emit('message:new', saved);
            io.to(`user:${saved.receiver_id}`).emit('message:new', saved);

            ack?.({ ok: true, message: saved });
        } catch (err) {
            const msg = err.response?.data?.message || err.message || 'Failed to send message';
            ack?.({ ok: false, error: msg });
            socket.emit('error', { scope: 'message:send', message: msg });
        }
    });

    // Optional typing indicator: { to: userId, is_typing: boolean }
    socket.on('typing', (data = {}) => {
        if (data.to) {
            io.to(`user:${data.to}`).emit('typing', { from: me.id, is_typing: !!data.is_typing });
        }
    });

    socket.on('disconnect', () => {
        // Optional: presence tracking
    });
});

server.listen(PORT, () => {
    console.log(`Socket server listening on :${PORT}`);
});