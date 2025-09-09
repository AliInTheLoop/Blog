function updateDateTime() {
  const now = new Date();

  const currentDateTime = now.toLocaleString();

  // update the `textContent` property of the `span` element with the `id` of `datetime`
  document.querySelector("#date").textContent = currentDateTime;
}

// call the `updateDateTime` function every second
setInterval(updateDateTime, 1000);

// is for the jorney header that the | will stop after 4 seconds
setTimeout(() => {
  document.querySelector("#title h1").classList.add("done");
}, 4000);

function setAction(action) {
  // Dynamisch das Formular-Action setzen
  document.getElementById("myForm").action = action;
}
