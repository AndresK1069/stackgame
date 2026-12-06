(() => {
  const areas = Array.from(document.querySelectorAll('map[name="plan-iut"] area'));
  const zonesRequises = areas.map((area) => area.dataset.zone);
  const zonesValidees = new Set();

  const img = document.querySelector('img[usemap="#plan-iut"]');
  const dialog = document.getElementById("enigme-dialog");
  const frame = document.getElementById("enigme-frame");
  const closeButton = document.getElementById("enigme-close");
  const progElement = document.getElementById("progression");
  const victoireElement = document.getElementById("victoire");

  function majProgression() {
    progElement.textContent = zonesValidees.size + '/' + zonesRequises.length;
  }
  majProgression();

  const coordsInitiales = areas.map((area) => area.coords.split(",").map(Number));

  function ajusterAreas() {
    if (!img.naturalWidth) return;
    const ratio = img.clientWidth / img.naturalWidth;
    areas.forEach((area, i) => {
      area.coords = coordsInitiales[i].map((coords) => Math.round(coords * ratio)).join(",");
    });
  }

  img.addEventListener("load", ajusterAreas);
  window.addEventListener("resize", ajusterAreas);
  ajusterAreas();

  function ouvrirEnigme(url) {
    frame.src = url;
    if (!dialog.open) dialog.showModal();
  }

  function fermerEnigme() {
    if (dialog.open) dialog.close();
  }

  dialog.addEventListener("close", () => {
    frame.src = "about:blank";
  });

  closeButton.addEventListener("click", fermerEnigme);

  dialog.addEventListener("click", (event) => {
    if (event.target === dialog) fermerEnigme();
  });

  areas.forEach((area) => {
    area.addEventListener("click", (event) => {
      event.preventDefault();
      ouvrirEnigme(area.href);
    });
  });

  window.addEventListener("message", (event) => {
    if (!event.data || event.data.type !== "enigme_validee") return;
    if (!zonesRequises.includes(event.data.zone)) return;

    zonesValidees.add(event.data.zone);
    majProgression();

    setTimeout(fermerEnigme, 5000);

    if (zonesRequises.every((zone) => zonesValidees.has(zone))) {
      victoireElement.hidden = false;
      victoireElement.scrollIntoView({ behavior: "smooth", block: "nearest" });
    }
  });
})();
