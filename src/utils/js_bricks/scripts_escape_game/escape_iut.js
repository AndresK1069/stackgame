(() => {
  const areas = Array.from(document.querySelectorAll('map[name="plan-iut"] area'));
  const zonesRequises = areas.map((area) => area.dataset.zone);
  const zonesValidees = new Set();
  const DUREE_MAX = 30;
  let tempsTotal = 0;
  let tentative = null;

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
      ctx.fillStyle = "rgba(130, 255, 130, 0.6)";
      ctx.fill();
      ctx.strokeStyle = "#065e28";
      ctx.lineWidth = 2;
      ctx.stroke();
    });
  }

  function verrouillerZone(zone) {
    const area = areas.find((a) => a.dataset.zone === zone);
    if (!area) return;
    area.removeAttribute("href");
    area.alt = area.alt + " (résolue)";
  }

  function ouvrirEnigme(url, zone) {
    tentative = { zone, duree: DUREE_MAX, terminee: false };
    frame.src = url;
    if (!dialog.open) dialog.showModal();
  }

  function fermerEnigme() {
    if (dialog.open) dialog.close();
  }

  function terminerTentative(duree) {
    tempsTotal += DUREE_MAX - duree;
    tentative.terminee = true;
  }

  img.addEventListener("load", ajusterAreas);
  window.addEventListener("resize", ajusterAreas);
  ajusterAreas();

  dialog.addEventListener("close", () => {
    if (tentative && !tentative.terminee) {
      terminerTentative(tentative.duree);
    }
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
      ouvrirEnigme(area.href, area.dataset.zone);
    });
  });

  window.addEventListener("message", (event) => {
    const data = event.data;
    if (event.source !== frame.contentWindow || event.origin !== window.location.origin) return;
    if (!data || !["enigme_tick", "enigme_expiree", "enigme_validee"].includes(data.type)) return;
    if (!tentative || data.zone !== tentative.zone || !zonesRequises.includes(data.zone)) return;

    const dureeRestante = Number(data.duree);
    if (!Number.isFinite(dureeRestante)) return;
    const duree = Math.min(DUREE_MAX, Math.max(0, dureeRestante));

    if (data.type === "enigme_tick") {
      if (zonesValidees.has(data.zone)) return;
      tentative.duree = duree;
      tentative.terminee = false;
      return;
    }
    if (tentative.terminee) return;
    if (data.type === "enigme_expiree") {
      terminerTentative(duree);
      return;
    }

    terminerTentative(duree);
    zonesValidees.add(data.zone);
    verrouillerZone(data.zone);
    dessinerZonesResolues();
    majProgression();

    if (zonesRequises.every((zone) => zonesValidees.has(zone))) {
      victoireElement.hidden = false;
      fetch(finishUrl, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ temps_total: tempsTotal }),
      }).catch(() => {});
    }
  });
})();
