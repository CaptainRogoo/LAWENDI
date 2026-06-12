const express = require("express");
const bcrypt = require("bcryptjs");

const router = express.Router();

router.get("/create-admin", async (req, res) => {

const password = await bcrypt.hash("admin123",10);

res.json({
message:"Admin creation endpoint ready",
username:"admin",
password:"admin123"
});

});

module.exports = router;
