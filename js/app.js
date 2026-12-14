const contactForm = document.querySelector("#addForm, #editForm");
const deleteForms = document.querySelectorAll(".deleteForm");

deleteForms.forEach((form) => {
  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    if (!confirm("Delete this contact?")) return;

    try {
      const res = await fetch("./includes/api.php", {
        method: "POST",
        body: new FormData(e.target),
      });

      if (!res.ok) throw new Error(`Status: ${res.status}`);

      const result = await res.json();
      alert(result.message);

      if (res.ok && result.success) window.location.reload();
    } catch (error) {
      console.error("Delete failed: ", error);
      alert("Something went wrong. Please try again.");
    }
  });
});

if (contactForm) {
  contactForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const button = contactForm.querySelector("button[type='submit']");
    button.disable = true; // no double-click chaos

    // Send data to PHP
    try {
      const res = await fetch("../includes/api.php", {
        method: "POST",
        body: new FormData(contactForm),
      });

      const result = await res.json();
      alert(result.message);

      if (res.ok && result.success) {
        window.location.href = "../index.php";
        return;
      }
    } catch (error) {
      console.error("Request failed: ", error);
      alert("Something went wrong.");
    }

    button.disabled = true; // let them retry
  });
}
