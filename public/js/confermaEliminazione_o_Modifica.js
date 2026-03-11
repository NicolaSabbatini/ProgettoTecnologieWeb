const script = document.createElement('script');
script.src = 'https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js';
script.integrity = 'sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==';
script.crossOrigin = 'anonymous';
script.referrerPolicy = 'no-referrer';

document.head.appendChild(script);

//AREA AMMINISTRATORE

function confermaEliminazionePaziente(ev, nome, cognome) {
    ev.preventDefault();
    var rotta = ev.currentTarget.getAttribute('href');
    

    swal({
        title: "Sei sicuro di voler eliminare " + nome + " " + cognome + " dalla lista pazienti?",
        text: "L'eliminazione di un paziente è un'operazione irreversibile",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willDelete) => {
        if (willDelete) {
            window.location.href = rotta;
        }
    });
}



function confermaEliminazioneFaq(ev) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');

    swal({
        title: "Sei sicuro di voler eliminare questa faq?",
        text: "L'eliminazione di una faq è un'operazione irreversibile",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willDelete) => {
        if (willDelete) {
            
            form.submit();
        }
    });
}

function confermaModificaFaq(ev) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');


    swal({
        title: "Sei sicuro di voler modificare questa faq?",
        text: "Potrai modificare nuovamente la faq in qualsiasi momento",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willUpdate) => {
        if (willUpdate) {
            form.submit();
        }
    });
}


function confermaEliminazioneMedico(ev, nome, cognome) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');

    swal({
        title: "Sei sicuro di voler eliminare " + nome + " " + cognome + " dalla lista medici?",
        text: "L'eliminazione di un medico è un'operazione irreversibile che comporta anche l'eliminazione dei pazienti a lui associati ",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willDelete) => {
        if (willDelete) {
            form.submit();

        }
    });
}

function confermaModificaMedico(ev, nome, cognome) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');

    swal({
        title: "Sei sicuro di voler modificare i dati di " + nome + " " + cognome + "?",
        text: "Potrai modificare nuovamente i suoi dati in qualsiasi momento",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willUpdate) => {
        if (willUpdate) {
            form.submit();
        }
    });
}

function confermaEliminazioneDisturbo(ev) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');

    swal({
        title: "Sei sicuro di voler eliminare questo disturbo?",
        text: "L'eliminazione di un disturbo è un'operazione irreversibile",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willDelete) => {
        if (willDelete) {
            form.submit();
        }
    });
}

function confermaModificaDisturbo(ev) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');

    swal({
        title: "Sei sicuro di voler modificare questo disturbo?",
        text: "Potrai modificare nuovamente il disturbo in qualsiasi momento",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willUpdate) => {
        if (willUpdate) {
            form.submit();
        }
    });
}


//AREA PAZIENTE
function confermaEliminazioneEpisodio(ev, disturbo) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');

    swal({
        title: "Sei sicuro di voler eliminare questo episodio di " + disturbo + "?",
        text: "L'eliminazione di un episodio di disturbo è un'operazione irreversibile",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willDelete) => {
        if (willDelete) {
            
            form.submit();
        }
    });
}

function confermaModificaDati(ev) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');

    swal({
        title: "Sei sicuro di voler modificare i tuoi dati anagrafici?",
        text: "Potrai modificare nuovamente i tuoi dati in qualsiasi momento",
        icon: "warning",
        buttons: true,
        dangerMode: true
    })
    .then((willUpdate) => {
        if (willUpdate) {
            form.submit();
        }
    });
}
//vale sia per pazienti che per medici
function confermaModificaPassword(ev) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');

    swal({
        title: "Sei sicuro di voler modificare la tua password?",
        text: "Potrai modificare nuovamente la password in qualsiasi momento",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willDelete) => {
        if (willDelete) {
            form.submit();
        }
    });
}

function successoAggiuntaEpisodio(ev) {
    ev.preventDefault();
    const form = ev.target.closest('form'); 
    const rotta = form.getAttribute('action');

    swal({
        title: "Episodio aggiunto con successo!",
        text: "L'episodio di disturbo è stato aggiunto correttamente",
        icon: "success",
        button: "Continua"
    })
    .then(() => {
        
        form.submit();
    });
}



//AREA CLINICO
function confermaModificaTerapia(ev) {
    ev.preventDefault();
    const form = ev.target.closest('form'); // Assicura che il form corretto sia selezionato
    const rotta = form.getAttribute('action');

    swal({
        title: "Sei sicuro di voler modificare questa terapia?",
        text: "Potrai modificare nuovamente la terapia in qualsiasi momento",
        icon: "warning",
        buttons: true,
        dangerMode: true
        })
    .then((willDelete) => {
        if (willDelete) {
            form.submit();
        }
    });
}

function disturbiVuoto(ev) {
    ev.preventDefault();
    const form = ev.target.closest('a'); // Assicura che il form corretto sia selezionato
    const rotta = form.getAttribute('action');

    swal({
        title: "Impossibile registrare un paziente",
        text: "L'amministratore non ha ancora definito alcun disturbo",
        icon: "error",
        button: "Continua"
    })
    .then(() => {
        
        form.submit();
    });
}

