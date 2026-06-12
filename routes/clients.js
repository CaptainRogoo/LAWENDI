const express = require("express");

const router = express.Router();

let clients = [];

router.get("/", (req, res) => {
 res.json(clients);
});

router.post("/", (req, res) => {

 clients.push(req.body);

 res.json({
  success:true,
  message:"Client Added"
 });

});

module.exports = router;
