const form = document.getElementById("clientForm");

if(form){

form.addEventListener("submit", async (e)=>{

e.preventDefault();

const data = {

full_name:
document.getElementById("full_name").value,

phone:
document.getElementById("phone").value,

national_id:
document.getElementById("national_id").value,

address:
document.getElementById("address").value,

guarantor:
document.getElementById("guarantor").value

};

await fetch("/api/clients",{

method:"POST",

headers:{
"Content-Type":"application/json"
},

body:JSON.stringify(data)

});

alert("Client Saved");

});

}
