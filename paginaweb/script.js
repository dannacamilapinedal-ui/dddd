document.getElementById("registroForm")?.addEventListener("submit", function(e) {
  const numero = document.querySelector("[name='numero']").value;
  const gmail = document.querySelector("[name='gmail']").value;

  if (!/^\d{10}$/.test(numero)) {
    alert("El número debe tener 10 dígitos.");
    e.preventDefault();
  }

  if (!gmail.endsWith("@gmail.com")) {
    alert("El correo debe ser @gmail.com.");
    e.preventDefault();
  }
});
