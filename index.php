<?php
date_default_timezone_set('America/Mexico_City');

$apps = [
    ["nombre"=>"REVFLOW","descripcion"=>"Presupuestos y seguimiento PEGE.","url"=>"https://presupuestos.revflow.online","clase"=>"purple"],
    ["nombre"=>"TASKBOARD","descripcion"=>"Gestión de tareas y avances.","url"=>"#","clase"=>"blue"],
    ["nombre"=>"COBRANZA","descripcion"=>"Control y seguimiento de cobranza.","url"=>"#","clase"=>"green"],
    ["nombre"=>"CAPITAL HUMANO","descripcion"=>"Incidencias, personal y evaluaciones.","url"=>"#","clase"=>"pink"],
    ["nombre"=>"TICKETS MANTENIMIENTO","descripcion"=>"Soporte interno y mantenimiento.","url"=>"https://tickets.revflow.online","clase"=>"orange"],
    ["nombre"=>"REPOSITORIO DIGITAL","descripcion"=>"Consulta de documentos digitales.","url"=>"#","clase"=>"gold"],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Portal Grupo REV</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
:root{
    --ink:#120a2a;
    --muted:#5c566d;
    --purple:#351183;
    --purple2:#5720c4;
    --orange:#ff5a00;
    --bg:#e9e3f1;
    --line:#d8cfe6;
}

*{box-sizing:border-box}

body{
    margin:0;
    font-family:"Segoe UI",Arial,sans-serif;
    background:
        radial-gradient(circle at top left, rgba(255,90,0,.10), transparent 30%),
        linear-gradient(180deg,#f4f0fa 0%,#e9e3f1 100%);
    color:var(--ink);
}

.page{
    max-width:1180px;
    margin:0 auto;
    padding:28px 24px 36px;
}

/* BANNER */
.banner{
    min-height:195px;
    border-radius:30px;
    background:
        linear-gradient(115deg,#2f0f78 0%,#4d18b0 48%,#ff5a00 115%);
    box-shadow:0 28px 70px rgba(36,18,82,.28);
    padding:30px 40px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:30px;
    overflow:hidden;
    position:relative;
}

.banner::before{
    content:"";
    position:absolute;
    right:-90px;
    top:-120px;
    width:360px;
    height:360px;
    border-radius:50%;
    background:rgba(255,255,255,.15);
}

.banner::after{
    content:"";
    position:absolute;
    right:180px;
    bottom:-120px;
    width:280px;
    height:280px;
    border-radius:48px;
    border:1px solid rgba(255,255,255,.18);
    transform:rotate(18deg);
}

.logo-box{
    position:relative;
    z-index:2;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:0;
    background:none;
    border:none;
    box-shadow:none;
}

.logo-box img{
    height:110px;
    width:auto;
    display:block;
    filter:
        drop-shadow(0 8px 18px rgba(0,0,0,.20));
}

.banner-title{
    position:relative;
    z-index:2;
    flex:1;
}

.banner-title h1{
    margin:0;
    color:white;
    font-size:43px;
    line-height:1.05;
    letter-spacing:-1.3px;
}

.banner-title p{
    margin:11px 0 0;
    color:rgba(255,255,255,.86);
    font-size:16.5px;
    font-weight:500;
}

.date{
    position:relative;
    z-index:2;
    background:rgba(255,255,255,.16);
    border:1px solid rgba(255,255,255,.25);
    color:white;
    border-radius:18px;
    padding:15px 20px;
    font-weight:900;
    white-space:nowrap;
}

/* ACCESOS */
.apps{
    margin-top:28px;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:22px;
}

.card{
    position:relative;
    min-height:165px;
    background:
        linear-gradient(145deg,#ffffff 0%,#fbfaff 100%);
    border:1px solid rgba(75,31,163,.16);
    border-radius:30px;
    padding:28px;
    text-decoration:none;
    color:var(--ink);
    box-shadow:0 18px 44px rgba(35,25,65,.11);
    transition:.25s ease;
    overflow:hidden;
}

.card::before{
    content:"";
    position:absolute;
    inset:0;
    background:
        radial-gradient(circle at 86% 18%, color-mix(in srgb,var(--c) 22%,transparent), transparent 31%),
        linear-gradient(90deg, color-mix(in srgb,var(--c) 13%,transparent), transparent 40%);
    opacity:.9;
}

.card::after{
    content:"";
    position:absolute;
    right:-38px;
    bottom:-42px;
    width:140px;
    height:140px;
    border-radius:34px;
    background:color-mix(in srgb,var(--c) 15%,white);
    transform:rotate(18deg);
}

.card:hover{
    transform:translateY(-7px);
    box-shadow:0 30px 64px rgba(35,25,65,.19);
}

.card h2,
.card p,
.card .open{
    position:relative;
    z-index:2;
}

.card h2{
    margin:0 0 12px;
    font-size:22px;
    line-height:1.1;
    color:var(--c);
    letter-spacing:-.35px;
}

.card p{
    margin:0;
    max-width:260px;
    color:#474057;
    font-size:14.8px;
    line-height:1.5;
    margin-bottom:42px;
}

.open{
    position:absolute;
    left:28px;
    bottom:22px;
    color:var(--c);
    font-weight:700;
    font-size:14px;
    display:flex;
    align-items:center;
    gap:8px;
}

.open::after{
    content:"→";
    font-size:18px;
}

.card:hover .open{
    transform:translateX(5px);
}

.purple{--c:#351183}
.blue{--c:#006ce5}
.green{--c:#008f3c}
.pink{--c:#bd145f}
.orange{--c:#ff5a00}
.gold{--c:#b88700}

/* FOOTER */
.footer{
    margin-top:24px;
    padding:17px 22px;
    background:white;
    border:1px solid var(--line);
    border-radius:20px;
    color:#3f3854;
    font-size:14px;
    display:flex;
    justify-content:space-between;
    gap:20px;
    box-shadow:0 14px 30px rgba(35,25,65,.07);
}

.footer strong{
    color:var(--orange);
}

@media(max-width:850px){
    .banner{
        flex-direction:column;
        align-items:flex-start;
    }

    .apps{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:620px){
    .page{
        padding:18px;
    }

    .banner{
        padding:28px 24px;
    }

    .banner-title h1{
        font-size:34px;
    }

    .apps{
        grid-template-columns:1fr;
    }

    .footer{
        flex-direction:column;
    }
}
</style>
</head>

<body>

<div class="page">

    <section class="banner">
        <div class="logo-box">
            <img src="logo.png" alt="Grupo REV">
        </div>

        <div class="banner-title">
            <h1>Portal Grupo REV</h1>
            <p>Accesos internos de operación y administración.</p>
        </div>

        <div class="date"><?= date('d/m/Y') ?></div>
    </section>

    <main class="apps">
        <?php foreach($apps as $app): ?>
            <a class="card <?= $app['clase'] ?>" href="<?= $app['url'] ?>">
                <h2><?= $app['nombre'] ?></h2>
                <p><?= $app['descripcion'] ?></p>
                <div class="open">Ingresar</div>
            </a>
        <?php endforeach; ?>
    </main>

    <div class="footer">
        <div><strong>Soporte:</strong> Área de Sistemas</div>
        <div>© <?= date('Y') ?> Grupo REV</div>
    </div>

</div>

</body>
</html>