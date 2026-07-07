import { useState, useEffect } from 'react';

function App() {
  const [gatti, setGatti] = useState([]);
  const [ricerca, setRicerca] = useState("");
  const [ordinamento, setOrdinamento] = useState("");
  const [selezionati, setSelezionati] = useState([]);

  useEffect(() => {
    fetch('/sitoGattile/api/get_gatti.php')
      .then(response => response.json())
      .then(data => setGatti(data))
      .catch(error => console.error("Errore:", error));
  }, []);

  const toggleSelezione = (gattoCliccato) => {
    setSelezionati(prevSelezionati => {
      const giaSelezionato = prevSelezionati.some(g => g.id === gattoCliccato.id);
      let nuoviSelezionati = giaSelezionato 
        ? prevSelezionati.filter(g => g.id !== gattoCliccato.id)
        : [...prevSelezionati, { id: gattoCliccato.id, nome: gattoCliccato.nome }];

      const evento = new CustomEvent('gattiSelezionati', { detail: nuoviSelezionati });
      document.dispatchEvent(evento);
      return nuoviSelezionati;
    });
  };

  let gattiFiltrati = gatti.filter(gatto => 
    gatto.nome.toLowerCase().includes(ricerca.toLowerCase()) ||
    gatto.descrizione.toLowerCase().includes(ricerca.toLowerCase()) ||
    gatto.razza.toLowerCase().includes(ricerca.toLowerCase())
  );

  if (ordinamento === "eta") gattiFiltrati.sort((a, b) => a.eta - b.eta);
  else if (ordinamento === "colore_pelo") gattiFiltrati.sort((a, b) => a.colore_mantello.localeCompare(b.colore_mantello));
  else if (ordinamento === "data_arrivo") gattiFiltrati.sort((a, b) => new Date(b.data_arrivo) - new Date(a.data_arrivo)); 

  return (
    <div>
      <div className="controlli-react" style={{ marginBottom: '20px', display: 'flex', gap: '15px' }}>
        <input type="text" placeholder="Cerca per nome, storia o razza..." value={ricerca} onChange={(e) => setRicerca(e.target.value)} style={{ padding: '8px', width: '250px' }} />
        <select value={ordinamento} onChange={(e) => setOrdinamento(e.target.value)} style={{ padding: '8px' }}>
          <option value="">Ordina per...</option>
          <option value="eta">Età (Crescente)</option>
          <option value="colore_pelo">Colore del pelo (A-Z)</option>
          <option value="data_arrivo">Data di Arrivo (Più recenti)</option>
        </select>
      </div>

      <div className="gallery-container" style={{ display: 'flex', gap: '20px', flexWrap: 'wrap' }}>
        {gattiFiltrati.map((gatto) => {
          const isSelezionato = selezionati.some(g => g.id === gatto.id);
          return (
            <div 
              key={gatto.id} 
              className={`cat-card ${isSelezionato ? 'selezionato' : ''}`} 
              onClick={() => toggleSelezione(gatto)}
              style={{ border: isSelezionato ? '3px solid blue' : '1px solid #ccc', padding: '15px', cursor: 'pointer', borderRadius: '8px', width: '280px', backgroundColor: '#fff' }}
            >
              {/* TRUCCO IMMAGINE: Prova a caricare l'ID. Se fallisce, carica il placeholder! */}
              <img 
                src={`/sitoGattile/assets/img/gatti/${gatto.id}.jpg`} 
                alt={`Foto di ${gatto.nome}`} 
                style={{ width: '100%', height: '200px', objectFit: 'cover', borderRadius: '8px' }}
                onError={(e) => { e.target.onerror = null; e.target.src = "/sitoGattile/assets/placeholder_gatto.png"; }} 
              />
              <h3 style={{color: '#ff9800'}}>{gatto.nome} ({gatto.sesso})</h3>
              <p style={{fontSize: '0.9em', color: '#555'}}><strong>Arrivo:</strong> {new Date(gatto.data_arrivo).toLocaleDateString('it-IT')}</p>
              
              <hr style={{margin: '10px 0'}}/>
              
              <div style={{fontSize: '0.9em', display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '5px'}}>
                <p><strong>Razza:</strong><br/>{gatto.razza}</p>
                <p><strong>Età:</strong><br/>{gatto.eta} mesi</p>
                <p><strong>Mantello:</strong><br/>{gatto.colore_mantello}</p>
                <p><strong>Pelo:</strong><br/>{gatto.lunghezza_pelo}</p>
                <p><strong>Occhi:</strong><br/>{gatto.colore_occhi}</p>
                <p><strong>Peso:</strong><br/>{gatto.peso} Kg</p>
              </div>

              <hr style={{margin: '10px 0'}}/>
              <p style={{fontSize: '0.9em', fontStyle: 'italic'}}>{gatto.descrizione}</p>
            </div>
          );
        })}
      </div>
    </div>
  );
}
export default App;