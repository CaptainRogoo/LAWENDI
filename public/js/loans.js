const loanForm =
document.getElementById("loanForm");

loanForm.addEventListener(
"submit",
async(e)=>{

e.preventDefault();

const data = {

client_id:
document.getElementById("client_id").value,

amount:
document.getElementById("amount").value,

interest:
document.getElementById("interest").value,

issue_date:
document.getElementById("issue_date").value,

due_date:
document.getElementById("due_date").value,

repayment_frequency:
document.getElementById(
"repayment_frequency"
).value

};

const response =
await fetch("/api/loans",{

method:"POST",

headers:{
"Content-Type":"application/json"
},

body:JSON.stringify(data)

});

const loan =
await response.json();

alert(
"Loan Created. Balance: "
+ loan.balance
);

});
