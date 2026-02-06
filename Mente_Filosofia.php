<?php include 'header.php'; ?>

<style>
    .page-header { padding: 150px 0 80px; background: var(--void-black); text-align: center; }
    .mv-card {
        background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 4rem 2rem; transition: 0.5s; height: 100%; position: relative; overflow: hidden;
    }
    .mv-card:hover { border-color: var(--champagne-gold); transform: translateY(-10px); background: rgba(212, 175, 55, 0.05); }
    .mv-icon { font-size: 3rem; color: var(--champagne-gold); margin-bottom: 2rem; }
</style>

<div class="page-header">
    <h1 class="display-3 text-white serif reveal">Nuestra Esencia</h1>
    <p class="text-gold letter-spacing-2 reveal">EL CÓDIGO MENTEFACTURING</p>
</div>

<section class="pb-5">
    <div class="container pb-5">
        <div class="row g-5">
            <div class="col-md-6">
                <div class="mv-card reveal">
                    <i class="fas fa-chess-king mv-icon"></i>
                    <h3 class="serif text-white mb-3">Misión</h3>
                    <p class="text-grey">
                        Brindar soluciones estratégicas en consultoría fiscal, contable y administrativa de la más alta precisión. No solo resolvemos problemas; producimos capital inteligente que blinda y potencia el crecimiento de nuestros socios a través de una arquitectura intelectual superior.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mv-card reveal">
                    <i class="fas fa-eye mv-icon"></i>
                    <h3 class="serif text-white mb-3">Visión</h3>
                    <p class="text-grey">
                        Ser el estándar de oro (Gold Standard) en consultoría empresarial. Ser reconocidos como la firma que redefinió la eficiencia institucional en México, integrando tres décadas de experiencia con una innovación constante para orquestar el éxito de las organizaciones del futuro.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>