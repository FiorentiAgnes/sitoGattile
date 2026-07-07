import React, { useState, useEffect } from 'react';

function GattiComponent() {
    const [gatti, setGatti] = useState([]);

    useEffect(() => {
        
        fetch('api/get_gatti.php') 
            .then(res => res.json())
            .then(data => setGatti(data))
            .catch(err => console.error("Errore fetch:", err));
    }, []);

    const selezionaGatto = (gatto) => {
        
        const evento = new CustomEvent('gattoSelezionato', {
            detail: { gattoId: gatto.id, nome: gatto.nome }
        });
        document.dispatchEvent(evento);
    };

    return (
        <div>
            {gatti.map(gatto => (
                <div key={gatto.id} onClick={() => selezionaGatto(gatto)} className="card">
                    {gatto.nome}
                </div>
            ))}
        </div>
    );
}

export default GattiComponent;