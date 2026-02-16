document.addEventListener("DOMContentLoaded", () => {
const urlDati = "getData.php";
  const urlServer = "save.php";

  const sezioneModifica = document.getElementById("sezioneModifica");
  const campoPwdLogin = document.getElementById("campoPasswordLogin");
  const btnLogin = document.getElementById("btnLogin");

  const nome = document.getElementById("nome");
  const gold = document.getElementById("gold");
  const descrizione = document.getElementById("descrizione");
  const importo = document.getElementById("importo");

  const btnAdd = document.getElementById("btnAggiungi");
  const btnRemove = document.getElementById("btnRimuovi");

  const sezioneTabella = document.querySelector("#sezioneTabella");
  const sezioneStorico = document.querySelector("#sezioneStorico");
  const corpo = sezioneTabella?.querySelector("tbody");
  const intestazione = sezioneTabella?.querySelector("h2");
  const log = document.getElementById("storico");

  async function inviaAlServer(dati) {
    const formData = new FormData();
    for (const [k, v] of Object.entries(dati)) formData.append(k, v);
    const r = await fetch(urlServer, { method: "POST", body: formData });
    return r.ok ? r.json() : null;
  }

  async function login() {
    const res = await inviaAlServer({ azione: "verifica", password: campoPwdLogin.value });
    if (res?.status === "ok") {
      sezioneModifica.classList.remove("d-none");
      mostraStorico();
      document.getElementById("sezioneLogin").classList.add("d-none");
    } else {
      alert("Password errata");
    }
  }

  async function aggiungi(e) {
    e?.preventDefault();
    if (!nome.value || !gold.value) return alert("Campi mancanti.");
    const res = await inviaAlServer({ azione: "aggiungi", nome: nome.value, gold: gold.value });
    if (res?.status === "success") mostra();
    else alert(res?.message || "Errore durante l’aggiunta.");
  }

  async function rimuovi(e) {
    e?.preventDefault();
    if (!descrizione.value || !importo.value) return alert("Campi mancanti.");
    const res = await inviaAlServer({ azione: "rimuovi", descrizione: descrizione.value, gold: importo.value });
    if (res?.status === "success") mostra();
    else alert(res?.message || "Errore durante la rimozione.");
  }

  async function mostra() {
    const r = await fetch(urlDati, { cache: "no-store" });
    if (!r.ok) return alert("Errore caricamento dati.");
    const dati = await r.json();

    if (intestazione)
      intestazione.textContent = `TABELLA — Totale: ${dati.totale_generale || 0} | In Cassa: ${dati.totale_cassa || 0}`;

    if (corpo) {
      const settimane = Object.keys(dati)
        .filter(k => !["spese", "totale_generale", "totale_cassa", "log"].includes(k))
        .sort((a, b) => parseInt(b.replace(/\D/g, "")) - parseInt(a.replace(/\D/g, "")));

      corpo.innerHTML =
        settimane.map(settimana => {
          const entrate = dati[settimana]?.totale_settimanale || 0;
          const speseSettimana = (dati.spese || []).filter(s => s.settimana === settimana);
          const uscite = speseSettimana.reduce((s, x) => s + Number(x.importo), 0);
          const conteggio = {};
          for (const s of speseSettimana) {
            if (!conteggio[s.descrizione]) conteggio[s.descrizione] = { q: 0, imp: s.importo };
            conteggio[s.descrizione].q++;
          }
          const elenco = Object.entries(conteggio)
            .map(([d, i]) => `${d} x${i.q} (${i.imp})`)
            .join(", ") || "-";
          return `<tr><th>${settimana}</th><td>${entrate}</td><td>${uscite}</td><td>${elenco}</td></tr>`;
        }).join("") || '<tr><td colspan="4">Nessun dato disponibile</td></tr>';
    }
  }

  if (btnLogin) btnLogin.addEventListener("click", login);
  if (btnAdd) btnAdd.addEventListener("click", aggiungi);
  if (btnRemove) btnRemove.addEventListener("click", rimuovi);

  mostra();

  async function mostraStorico() {
    const r = await fetch(urlDati, { cache: "no-store" });
    if (!r.ok) return;
    const dati = await r.json();

    sezioneStorico.classList.remove("d-none");

    if (dati.log?.length) {
      const l = [...dati.log].reverse();
      log.innerHTML = `
        <table class="table table-striped">
          <thead><tr><th>Data</th><th>Azione</th><th>Utente</th><th>Importo</th><th>Descrizione</th></tr></thead>
          <tbody>${l.map(r => `<tr><td>${r.data}</td><td>${r.azione}</td><td>${r.utente}</td><td>${r.importo}</td><td>${r.descrizione}</td></tr>`).join("")}</tbody>
        </table>`;
    } else {
      log.innerHTML = "<p>Nessuna operazione registrata.</p>";
    }
  }
});
