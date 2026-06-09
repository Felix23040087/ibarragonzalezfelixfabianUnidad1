document
.getElementById("registroForm")
.addEventListener("submit",function(e){

let password =
document.querySelector(
"[name=password]"
).value;

if(password.length < 8){
alert("La contraseña debe tener al menos 8 caracteres");
e.preventDefault();
}

});