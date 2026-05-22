 const Role = require("../models/Role");
const createRole = async (req, res) => {
  try {
    
    const { name, permissions } = req.body;
  
    const role = await Role.create({ name, permissions });

    res.status(201).json({ message: "Role created successfully", role });
  } catch (error) {
    res.status(500).json({ message: "Error creating role", error: error.message });
  }
}

const getRoles = async (req, res) => {
  try {
    const roles = await Role.find();
    res.status(200).json({ roles });
  } catch (error) {
    res.status(500).json({ message: "Error fetching roles", error: error.message });
  }         };


const fetchRoles = async (req, res) => {
  try {
    const roles = await Role.find();
    res.status(200).json({ roles });
  } catch (error) {
    res.status(500).json({ message: "Error fetching roles", error: error.message });
  }
};

// Call the function to fetch and log roles

module.exports = { 
    createRole,
    getRoles,
    fetchRoles };