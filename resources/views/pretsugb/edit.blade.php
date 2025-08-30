<!DOCTYPE html> <html> <head> <title>Retour prêt (UGB)</title> </head> <body> <h1>Retour d’un ouvrage emprunté - UGB</h1>
<form method="POST" action="{{ route('pretsugb.update', $pret->idPret) }}">
    @csrf
    @method('PUT')

    <label>Date de retour :</label><br>
    <input type="date" name="date_retour" value="{{ $pret->date_retour }}"><br><br>

    <button type="submit">✅ Valider le retour</button>
</form>

</body> </html>