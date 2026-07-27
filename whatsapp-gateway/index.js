const {
    default: makeWASocket,
    DisconnectReason,
    useMultiFileAuthState,
} = require("@whiskeysockets/baileys");

const express = require("express");
const QRCode = require("qrcode");
const cors = require("cors");

const app = express();

app.use(cors());
app.use(express.json());

const PORT = 3000;

let sock = null;
let qrCode = null;
let isConnected = false;

// =========================
// Start WhatsApp
// =========================
async function startSock() {

    const { state, saveCreds } = await useMultiFileAuthState("./sessions");

    sock = makeWASocket({
        auth: state,
        printQRInTerminal: false
    });

    sock.ev.on("creds.update", saveCreds);

    sock.ev.on("connection.update", async (update) => {

        const {
            connection,
            qr,
            lastDisconnect
        } = update;

        // QR Baru
        if (qr) {

            qrCode = await QRCode.toDataURL(qr);

            console.log("=================================");
            console.log("QR Generated");
            console.log("http://localhost:3000/qr");
            console.log("=================================");

        }

        // Berhasil login
        if (connection === "open") {

            isConnected = true;
            qrCode = null;

            console.log("=================================");
            console.log("WhatsApp Connected");
            console.log("=================================");

        }

        // Putus koneksi
        if (connection === "close") {

            isConnected = false;

            const shouldReconnect =
                lastDisconnect?.error?.output?.statusCode !==
                DisconnectReason.loggedOut;

            console.log("WhatsApp Disconnected");

            if (shouldReconnect) {

                console.log("Reconnect...");

                startSock();

            }

        }

    });

}

startSock();


// =========================
// Home
// =========================

app.get("/", (req, res) => {

    res.json({

        success: true,
        message: "WhatsApp Gateway Running"

    });

});


// =========================
// QR
// =========================

app.get("/qr", (req, res) => {

    if (isConnected) {

        return res.json({

            success: true,
            connected: true,
            message: "WhatsApp Connected"

        });

    }

    if (!qrCode) {

        return res.json({

            success: false,
            connected: false,
            message: "QR belum tersedia"

        });

    }

    res.json({

        success: true,
        connected: false,
        qr: qrCode

    });

});


// =========================
// Status
// =========================

app.get("/status", (req, res) => {

    res.json({

        connected: isConnected

    });

});


// =========================
// Send Message
// =========================

app.post("/send", async (req, res) => {

    try {

        const { number, message } = req.body;

        if (!number || !message) {

            return res.status(400).json({

                success: false,
                message: "number dan message wajib diisi"

            });

        }

        if (!isConnected) {

            return res.status(400).json({

                success: false,
                message: "WhatsApp belum terhubung"

            });

        }

        const jid =
            number.replace(/\D/g, "") + "@s.whatsapp.net";

        await sock.sendMessage(jid, {

            text: message

        });

        res.json({

            success: true,
            message: "Pesan berhasil dikirim"

        });

    } catch (err) {

        console.log(err);

        res.status(500).json({

            success: false,
            error: err.message

        });

    }

});


// =========================
// Logout Device
// =========================

app.post("/logout", async (req, res) => {

    try {

        if (sock) {

            await sock.logout();

        }

        res.json({

            success: true

        });

    } catch (err) {

        res.status(500).json({

            success: false,
            error: err.message

        });

    }

});


// =========================
// Start Server
// =========================

app.listen(PORT, () => {

    console.log("=================================");
    console.log("Gateway Running");
    console.log(`http://localhost:${PORT}`);
    console.log("=================================");

});