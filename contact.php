<?php include 'header.php'; ?>

<h1>Nous contacter</h1>

<div class="contact-wrapper">

    <div style="flex: 1; min-width: 300px;">
        <form action="#" method="POST"
            style="background: #fff; padding: 20px; border-radius: 5px; border: 1px solid #ddd;">
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom">
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label>Message</label>
                <textarea name="message" rows="4"></textarea>
            </div>
            <button type="submit" class="btn">Envoyer</button>
        </form>
    </div>

    <div style="flex: 1; min-width: 300px;">
        <div style="background: #fff; padding: 20px; border-radius: 5px; border: 1px solid #ddd; margin-bottom: 20px;">
            <h3>Nos Coordonnées</h3>
            <p><strong>Adresse :</strong> 1 Rue Sainte-Marie, 92400 Courbevoie</p>
            <p><strong>Téléphone :</strong> 01 23 45 67 89</p>
            <p><strong>Email :</strong> contact@smartbike.fr</p>
            <p><strong>Horaires :</strong> Lun-Ven : 9h - 18h</p>
        </div>

        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2623.1720451526976!2d2.2559406765054453!3d48.893058271336926!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e665caee7aa6cb%3A0xa2669dbf6c1ea643!2sEPSI%20-%20Ecole%20d%E2%80%99ing%C3%A9nierie%20informatique%20-%20Paris!5e0!3m2!1sfr!2sfr!4v1765037405285!5m2!1sfr!2sfr"
            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
</div>

<?php include 'footer.php'; ?>