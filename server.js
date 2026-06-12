const loanRoutes =
require("./routes/loans");const express = require("express");
const path = require("path");
const clientRoutes = require("./routes/clients");

const app = express();

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

app.use(express.static(path.join(__dirname, "public")));

app.get("/", (req, res) => {
  res.sendFile(path.join(__dirname, "public", "login.html"));
});

const PORT = 3000;

app.use("/api/clients", clientRoutes);
app.use("/api/loans", loanRoutes);
app.listen(PORT, () => {
  console.log(`LAWENDI LMS running on port ${PORT}`);
});
