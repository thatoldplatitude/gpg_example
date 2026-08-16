const form = document.getElementById("keyForm");
const result = document.getElementById("result");
const fileNameInput = document.getElementById("fileName");
const textAreaInput = document.getElementById("keyTextArea");


form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const formData = new FormData(form);
  try {
    let res = await fetch("/endpoints/savePublicKey.php", {
    method:"POST",
    body: formData
  });

  const resJson = await res.json();
  console.log(resJson);
  } catch (err) {
    console.error("Ooph, some err",err);
  }


});