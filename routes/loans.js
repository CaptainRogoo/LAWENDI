const express = require("express");

const router = express.Router();

let loans = [];

router.get("/", (req,res)=>{
 res.json(loans);
});

router.post("/", (req,res)=>{

 const amount =
 Number(req.body.amount);

 const interest =
 Number(req.body.interest);

 const total =
 amount + interest;

 const loan = {

 id: loans.length + 1,

 client_id:req.body.client_id,

 amount,

 interest,

 total_payable:total,

 balance:total,

 issue_date:req.body.issue_date,

 due_date:req.body.due_date,

 repayment_frequency:
 req.body.repayment_frequency,

 status:"Active"

 };

 loans.push(loan);

 res.json(loan);

});

module.exports = router;
