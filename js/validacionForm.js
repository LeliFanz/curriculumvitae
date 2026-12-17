const contactForm = document.forms.contacto;
const responseMessage = document.querySelector(".respuesta");
const submitButton = document.getElementById("enviar");

contactForm.addEventListener("submit", async (event) => {
  event.preventDefault();
  responseMessage.textContent = "";
  responseMessage.className = "respuesta";
  submitButton.disabled = true;
  submitButton.textContent = "Enviando...";

  try {
    const response = await fetch(contactForm.action, {
      method: "POST",
      body: new FormData(contactForm),
      headers: { Accept: "application/json" },
    });
    let result;
    try {
      result = await response.json();
    } catch {
      throw new Error("No se recibió una respuesta válida del servidor.");
    }

    if (!response.ok) {
      throw new Error(result.message || "No se pudo enviar el mensaje.");
    }

    responseMessage.textContent = result.message;
    responseMessage.classList.add("respuesta_ok");
    contactForm.reset();
  } catch (error) {
    responseMessage.textContent =
      error.message || "No se pudo conectar. Inténtalo nuevamente.";
    responseMessage.classList.add("respuesta_error");
  } finally {
    submitButton.disabled = false;
    submitButton.textContent = "Enviar";
  }
});

contactForm.addEventListener("reset", () => {
  responseMessage.textContent = "";
  responseMessage.className = "respuesta";
});

