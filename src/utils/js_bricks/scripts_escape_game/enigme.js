(() => {
  const DUREE_MAX = 30;

  const enigmes = {
    ba1: { titre: "BA1 - GARROS", duree: DUREE_MAX, question: "Résous t² + 2t = 15 (donne les deux solutions, ex: 5 et 12).",
      valider: (val) => {
        const nums = (val.match(/-?\d+/g) || []).map(Number);
        return nums.includes(3) && nums.includes(-5) && new Set(nums).size >= 2;
      }
    },

    ba2: { titre: "BA2 - BOUCHER", duree: DUREE_MAX, question: "Combien vaut 7 × 8 ?", valider: (val) => Number(val.trim()) === 56 },

    ba3: { titre: "BA3 - BASTIE", duree: DUREE_MAX, question: "Combien vaut 3x + 5 quand x = 4 ?", valider: (val) => Number(val.trim()) === 17 },

    ba4: { titre: "BA4 - ST EXUPERY", duree: DUREE_MAX, question: "Résous 2x + 6 = 20. Combien vaut x ?", valider: (val) => Number(val.trim()) === 7 },

    ba5: { titre: "BA5 - MERMOZ", duree: DUREE_MAX, question: "Combien vaut le nombre binaire 1010 en décimal ?", valider: (val) => Number(val.trim()) === 10},

    ba6: { titre: "BA6 - BLERIOT", duree: DUREE_MAX, question: "Quelle est la racine carrée positive de 144 ?", valider: (val) => Number(val.trim()) === 12 },

    ba7: { titre: "BA7 - ANCIENNE LOGE GARDIEN", duree: DUREE_MAX, question: "Quel est le prochain nombre de la suite 2, 4, 8, 16, … ?", valider: (val) => Number(val.trim()) === 32 },

    ba8: { titre: "BA8 - MODULAIRES", duree: DUREE_MAX, question: "Quel est le reste de la division euclidienne de 47 par 5 ?", valider: (val) => Number(val.trim()) === 2 }
  };

  const root = document.getElementById("enigme");
  const zoneId = enigmes[root.dataset.zone] ? root.dataset.zone : "ba1";
  const enigme = enigmes[zoneId];

  const timerElement = document.getElementById("timer");
  const messageElement = document.getElementById("message");
  const reponseElement = document.getElementById("reponse");
  const validerButton = document.getElementById("btn-valider");
  const retryButton = document.getElementById("btn-retry");

  document.getElementById("titre-zone").textContent = enigme.titre;
  document.getElementById("question").textContent = enigme.question;

  let expire = false;
  let interval = null;

  function lancerTimer() {
    clearInterval(interval);
    enigme.duree = DUREE_MAX;
    expire = false;
    validerButton.disabled = false;
    timerElement.textContent = enigme.duree;
    messageElement.textContent = "";
    window.parent.postMessage({ type: "enigme_tick", zone: zoneId, duree: enigme.duree }, window.location.origin);

    interval = setInterval(() => {
      enigme.duree -= 1;
      timerElement.textContent = enigme.duree;
      if (enigme.duree <= 0) {
        clearInterval(interval);
        expire = true;
        validerButton.disabled = true;
        retryButton.disabled = false;
        messageElement.textContent = "Temps écoulé ! Clique sur Recommencer pour réessayer.";
        window.parent.postMessage({ type: "enigme_expiree", zone: zoneId, duree: enigme.duree }, window.location.origin);
      } else {
        window.parent.postMessage({ type: "enigme_tick", zone: zoneId, duree: enigme.duree }, window.location.origin);
      }
    }, 1000);
  }

  document.getElementById("form-enigme").addEventListener("submit", (event) => {
    event.preventDefault();
    if (expire) return;

    if (enigme.valider(reponseElement.value)) {
      clearInterval(interval);
      validerButton.disabled = true;
      messageElement.textContent = "Bonne réponse ! Zone débloquée.";
      window.parent.postMessage({ type: "enigme_validee", zone: zoneId, duree: enigme.duree }, window.location.origin);
      
    } else {
      messageElement.textContent = "Réponse incorrecte, réessaie avant la fin du temps.";
    }
  });

  document.getElementById("btn-retry").addEventListener("click", () => {
    reponseElement.value = "";
    lancerTimer();
  });

  lancerTimer();
})();
