let db;

function setDB(connection) {
  db = connection;
}

const mysql = require("mysql2/promise");

// --- Drivers ---
async function addDriver(name, phone, email, password) {
  const sql = `INSERT INTO drivers (name, phone, email, password) VALUES (?, ?, ?, ?)`;
  const [result] = await db.execute(sql, [name, phone, email, password]);
  return result.insertId;
}

async function getAllDrivers() {
  const [rows] = await db.execute(`SELECT * FROM drivers`);
  return rows;
}

// --- Ambulances ---
async function addAmbulance(vehicle_number, driver_id) {
  const sql = `INSERT INTO ambulances (vehicle_number, driver_id) VALUES (?, ?)`;
  const [result] = await db.execute(sql, [vehicle_number, driver_id]);
  return result.insertId;
}

async function updateAmbulanceLocation(ambulance_id, lat, lng) {
  await db.execute(
    `UPDATE ambulances SET location_lat = ?, location_lng = ? WHERE ambulance_id = ?`,
    [lat, lng, ambulance_id]
  );
}

async function getAllAmbulances() {
  const [rows] = await db.execute(`SELECT * FROM ambulances`);
  return rows;
}

// --- Emergencies ---
async function createEmergency(patient_name, location_lat, location_lng, description) {
  const sql = `INSERT INTO emergencies (patient_name, location_lat, location_lng, description) VALUES (?, ?, ?, ?)`;
  const [result] = await db.execute(sql, [patient_name, location_lat, location_lng, description]);
  return result.insertId;
}

async function assignAmbulance(emergency_id, ambulance_id) {
  await db.execute(
    `UPDATE emergencies SET assigned_ambulance_id = ?, status = 'assigned' WHERE emergency_id = ?`,
    [ambulance_id, emergency_id]
  );
}

async function getAllEmergencies() {
  const [rows] = await db.execute(`SELECT * FROM emergencies`);
  return rows;
}

module.exports = {
  setDB,
  addDriver,
  getAllDrivers,
  addAmbulance,
  updateAmbulanceLocation,
  getAllAmbulances,
  createEmergency,
  assignAmbulance,
  getAllEmergencies,
};
