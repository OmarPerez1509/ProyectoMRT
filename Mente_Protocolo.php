<?php include('Mente_Header.php'); ?>

<section class="page-header">
    <h1 class="display-3 serif reveal">Hablemos de <span style="color:var(--gold)">Negocios.</span></h1>
    <p class="cinzel reveal text-muted">Protocolo de Atención Ejecutiva</p>
</section>

<section class="section-padding pt-0">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 reveal">
                <div class="mb-5">
                    <h5 class="cinzel small" style="color:var(--gold)">Sede Principal</h5>
                    <p class="serif h4"><?php echo $brand['address']; ?></p>
                </div>
                <div class="mb-5">
                    <h5 class="cinzel small" style="color:var(--gold)">Contacto Directo</h5>
                    <p class="serif h4"><?php echo $brand['email']; ?></p>
                    <p class="serif h4"><?php echo $brand['phone']; ?></p>
                </div>
            </div>
            
            <div class="col-lg-6 offset-lg-1 reveal">
                <div style="background: var(--glass); padding: 4rem; border: 1px solid rgba(212,175,55,0.1);">
                    <form id="contactForm">
                        <div class="mb-4">
                            <label class="cinzel small text-muted mb-2">Nombre Completo</label>
                            <input type="text" id="name" style="width: 100%; background: transparent; border: none; border-bottom: 1px solid rgba(255,255,255,0.2); color: #fff; padding: 10px 0; font-family:'Cormorant Garamond'; font-size:1.2rem;">
                        </div>
                        <div class="mb-4">
                            <label class="cinzel small text-muted mb-2">Organización / Empresa</label>
                            <input type="text" id="company" style="width: 100%; background: transparent; border: none; border-bottom: 1px solid rgba(255,255,255,0.2); color: #fff; padding: 10px 0; font-family:'Cormorant Garamond'; font-size:1.2rem;">
                        </div>
                        <div class="mb-5">
                            <label class="cinzel small text-muted mb-2">Área de Interés</label>
                            <input type="text" id="subject" placeholder="Ej: Fiscal, Talleres..." style="width: 100%; background: transparent; border: none; border-bottom: 1px solid rgba(255,255,255,0.2); color: #fff; padding: 10px 0; font-family:'Cormorant Garamond'; font-size:1.2rem;">
                        </div>
                        <button type="button" onclick="sendToWA()" class="btn-gold w-100">Iniciar Conversación</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function sendToWA() {
    let name = document.getElementById('name').value;
    let company = document.getElementById('company').value;
    let subject = document.getElementById('subject').value;
    let phone = "<?php echo $brand['wa_link']; ?>";
    let msg = `Hola Dra. Lety, soy ${name} de ${company}. Me interesa platicar sobre: ${subject}.`;
    window.open(`https://wa.me/${phone}?text=${encodeURIComponent(msg)}`, '_blank');
}
</script>

<?php include('Mente_Footer.php'); ?>