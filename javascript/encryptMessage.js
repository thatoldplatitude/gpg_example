const form = document.getElementById("encryptMessageForm");
const result = document.getElementById("result");
const fileNameInput = document.getElementById("fileName");
const textAreaInput = document.getElementById("messageTextArea");
const select = document.getElementById("selectRecipients");

document.addEventListener("DOMContentLoaded", async () => {
  try {
    const rez = await fetch('/endpoints/getAllRecipients.php');
    if (!rez.ok) {
      throw new Error(`HTTP error: ${rez.status}`);
    }

    const opts = await rez.json();
    console.dir(opts);
    for(let i = 0; i < opts.length; i++) {
      var opt = opts[i];
      var el = document.createElement("option");
      el.textContent = opt;
      el.value = opt;
      select.appendChild(el);
    }
  } catch (err) {
    console.error("Error fetching thangz.",err);
  }
});

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const formData = new FormData(form);
  const rs = Array.from(select.selectedOptions).map(option => option.value);
  console.log(rs);
  formData.set("recipients",JSON.stringify(rs));
  console.dir(formData);
  try {
    let res = await fetch("/endpoints/encryptMessage.php", {
    method:"POST",
    body: formData
  });

  const resJson = await res.json();
  console.log(resJson);
  } catch (err) {
    console.error("Ooph, some err",err);
  }


});