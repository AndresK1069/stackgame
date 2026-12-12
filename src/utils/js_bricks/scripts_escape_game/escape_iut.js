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
  const overlay = document.getElementById("plan-overlay");
  const finishUrl = document.querySelector("main.escape-game").dataset.finishUrl;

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
    dessinerZonesResolues();
  }

  // Les bâtiments déjà résolus sont recouverts en vert (calque posé sur le plan)
  function dessinerZonesResolues() {
    if (!img.naturalWidth) return;
    const ratio = img.clientWidth / img.naturalWidth;
    overlay.width = img.clientWidth;
    overlay.height = img.clientHeight;

    const ctx = overlay.getContext("2d");
    ctx.clearRect(0, 0, overlay.width, overlay.height);

    areas.forEach((area, i) => {
      if (!zonesValidees.has(area.dataset.zone)) return;

      const c = coordsInitiales[i].map((valeur) => valeur * ratio);
      let centreX;
      let centreY;

      ctx.beginPath();
      if (area.shape === "circle") {
        ctx.arc(c[0], c[1], c[2], 0, Math.PI * 2);
        centreX = c[0];
        centreY = c[1];
      } else {
        ctx.rect(c[0], c[1], c[2] - c[0], c[3] - c[1]);
        centreX = (c[0] + c[2]) / 2;
        centreY = (c[1] + c[3]) / 2;
      }
      ctx.fillStyle = "rgba(0, 107, 69, 0.6)";
      ctx.fill();
      ctx.strokeStyle = "#8EE6B0";
      ctx.lineWidth = 2;
      ctx.stroke();

      ctx.fillStyle = "#FFFFFF";
      ctx.font = "bold 20px sans-serif";
      ctx.textAlign = "center";
      ctx.textBaseline = "middle";
      ctx.fillText("✓", centreX, centreY);
    });
  }

  // Un bâtiment résolu n'est plus cliquable : on retire son lien
  function verrouillerZone(zone) {
    const area = areas.find((a) => a.dataset.zone === zone);
    if (!area) return;
    area.removeAttribute("href");
    area.alt = area.alt + " (résolue)";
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
      if (zonesValidees.has(area.dataset.zone)) return;
      ouvrirEnigme(area.href);
    });
  });

  window.addEventListener("message", (event) => {
    if (event.origin !== window.location.origin) return;
    if (!event.data || event.data.type !== "enigme_validee") return;
    if (!zonesRequises.includes(event.data.zone)) return;

    zonesValidees.add(event.data.zone);
    verrouillerZone(event.data.zone);
    dessinerZonesResolues();
    majProgression();

    if (zonesRequises.every((zone) => zonesValidees.has(zone))) {
      victoireElement.hidden = false;
      // Fin de partie : le serveur enregistre le score dans la base
      fetch(finishUrl, { method: "POST", credentials: "same-origin" }).catch(() => {});
      victoireElement.scrollIntoView({ behavior: "smooth", block: "nearest" });
    }
  });
})();
