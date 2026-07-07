import { useState, useEffect } from 'react';

function App() {
  const [gatti, setGatti] = useState([]);
  const [ricerca, setRicerca] = useState("");
  const [ordinamento, setOrdinamento] = useState("");
  const [selezionati, setSelezionati] = useState([]);

  useEffect(() => {
    // Recupero dati dal database
    fetch('/sitoGattile/api/get_gatti.php')
      .then(response => response.json())
      .then(data => setGatti(data))
      .catch(error => console.error("Errore nel recupero dei gatti:", error));
  }, []);

  const toggleSelezione = (nomeGatto) => {
    setSelezionati(prevSelezionati => {
      // Se il gatto è già selezionato, lo rimuovo. Altrimenti lo aggiungo.
      const nuoviSelezionati = prevSelezionati.includes(nomeGatto)
        ? prevSelezionati.filter(nome => nome !== nomeGatto)
        : [...prevSelezionati, nomeGatto];

      // Lancio l'evento Custom DOM con l'array aggiornato
      const evento = new CustomEvent('gattiSelezionati', { detail: nuoviSelezionati });
      document.dispatchEvent(evento);

      return nuoviSelezionati;
    });
  };

  // 1. Applica il Filtro di Ricerca (Nome o Descrizione)
  let gattiFiltrati = gatti.filter(gatto => 
    gatto.nome.toLowerCase().includes(ricerca.toLowerCase()) ||
    gatto.descrizione.toLowerCase().includes(ricerca.toLowerCase())
  );

  // 2. Applica l'Ordinamento
  if (ordinamento === "eta") {
    gattiFiltrati.sort((a, b) => a.eta - b.eta);
  } else if (ordinamento === "colore_pelo") {
    gattiFiltrati.sort((a, b) => a.colore_mantello.localeCompare(b.colore_mantello));
  } else if (ordinamento === "data_arrivo") {
    // Ordina dal più recente al meno recente
    gattiFiltrati.sort((a, b) => new Date(b.data_arrivo) - new Date(a.data_arrivo)); 
  }

  return (
    <div>
      {/* SEZIONE CONTROLLI: Ricerca e Ordinamento */}
      <div className="controlli-react" style={{ marginBottom: '20px', display: 'flex', gap: '15px' }}>
        <input 
          type="text" 
          placeholder="Cerca per nome o storia..." 
          value={ricerca}
          onChange={(e) => setRicerca(e.target.value)}
          style={{ padding: '8px', width: '250px' }}
        />
        <select value={ordinamento} onChange={(e) => setOrdinamento(e.target.value)} style={{ padding: '8px' }}>
          <option value="">Ordina per...</option>
          <option value="eta">Età (Crescente)</option>
          <option value="colore_pelo">Colore del pelo (A-Z)</option>
          <option value="data_arrivo">Data di Arrivo (Più recenti)</option>
        </select>
      </div>

      {/* SEZIONE GRIGLIA GATTI */}
      <div className="gallery-container" style={{ display: 'flex', gap: '20px', flexWrap: 'wrap' }}>
        {gattiFiltrati.map((gatto) => {
          const isSelezionato = selezionati.includes(gatto.nome);
          
          return (
            <div 
              key={gatto.id} 
              className={`cat-card ${isSelezionato ? 'selezionato' : ''}`} 
              onClick={() => toggleSelezione(gatto.nome)}
              style={{ border: isSelezionato ? '3px solid blue' : '1px solid #ccc', padding: '15px', cursor: 'pointer', borderRadius: '8px' }}
            >
              <img src="/sitoGattile/assets/placeholder_gatto.png" alt="Sagoma Gatto" width="150" />
              <h3>{gatto.nome}</h3>
              <p><strong>Razza:</strong> {gatto.razza}</p>
              {/* --- RIGA AGGIUNTA QUI SOTTO --- */}
              <p><strong>Colore del pelo:</strong> {gatto.colore_mantello}</p> 
              <p><strong>Età:</strong> {gatto.eta} mesi</p>
              <p>{gatto.descrizione}</p>
            </div>
          );
        })}
      </div>
    </div>
  );
}

export default App;