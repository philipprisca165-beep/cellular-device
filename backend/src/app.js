const express = require("express");
const http = require("http");
const { Server } = require("socket.io");
const cors = require("cors");
const helmet = require("helmet");
const bodyParser = require("body-parser");
require("dotenv").config();
const mysql = require("mysql2/promise");

const app = express();
app.use(cors());
app.use(helmet());
app.use(bodyParser.json());

// MySQL connection setup
async function connectDB() {
  try {
    const connection = await mysql.createConnection({
      host: process.env.DB_HOST,
      user: process.env.DB_USER,
      password: process.env.DB_PASSWORD,
      database: process.env.DB_NAME,
    });
    console.log("✅ Connected to MySQL");
    return connection;
  } catch (error) {
    console.error("❌ Database connection error:", error.message);
  }
}

let db;
connectDB().then((conn) => (db = conn));

// Simple API route
app.get("/api/health", (req, res) => {
  res.json({ message: "Backend is working with MySQL!" });
});

// Socket.io setup
const server = http.createServer(app);
const io = new Server(server, { cors: { origin: "*" } });

io.on("connection", (socket) => {
  console.log("Socket connected:", socket.id);

  socket.on("driver:location", (data) => {
    console.log("Driver location update:", data);
    io.emit("location:update", data);
  });

  socket.on("disconnect", () => {
    console.log("Socket disconnected:", socket.id);
  });
});

const PORT = process.env.PORT || 4000;
server.listen(PORT, () => console.log(`🚑 Backend running on port ${PORT}`));
