const form = document.getElementById("fingerprintForm");
const result = document.getElementById("result");
const select = document.getElementById("selectUser");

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

    const name = select.value;

    try {
        const response = await fetch(
            `/endpoints/getFingerprintByName.php?name=${encodeURIComponent(name)}`
        );

        if (!response.ok) {
            throw new Error(`HTTP error: ${response.status}`);
        }

        const fingerprint = await response.json();

        result.textContent = fingerprint.join("\n");
    } catch (error) {
        result.textContent = `Error: ${error.message}`;
    }
});