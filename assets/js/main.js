/* ==========================================================================
   main.js — comportamiento de la web
   ========================================================================== */
(function () {
  "use strict";

  var CONFIG = window.CONFIG || {};
  var I18N = window.I18N || {};
  var $  = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ------------------------------------------------------------------
     1. Idioma
     ------------------------------------------------------------------ */
  var idiomaActual = CONFIG.idiomaPorDefecto || "es";

  function idiomaInicial() {
    var url = new URLSearchParams(location.search).get("lang");
    if (url && I18N[url]) return url;
    try {
      var guardado = localStorage.getItem("idioma");
      if (guardado && I18N[guardado]) return guardado;
    } catch (e) { /* navegación privada */ }
    var nav = (navigator.language || "es").slice(0, 2);
    return I18N[nav] ? nav : (CONFIG.idiomaPorDefecto || "es");
  }

  function traducir(lang) {
    var dic = I18N[lang];
    if (!dic) return;
    idiomaActual = lang;

    document.documentElement.lang = lang;

    $$("[data-i18n]").forEach(function (el) {
      var t = dic[el.dataset.i18n];
      if (t != null) el.textContent = t;
    });

    $$("[data-i18n-html]").forEach(function (el) {
      var t = dic[el.dataset.i18nHtml];
      if (t != null) el.innerHTML = t;
    });

    /* data-i18n-attr="alt:clave" o varios separados por coma */
    $$("[data-i18n-attr]").forEach(function (el) {
      el.dataset.i18nAttr.split(",").forEach(function (par) {
        var trozos = par.split(":");
        var attr = trozos[0].trim();
        var clave = (trozos[1] || "").trim();
        if (dic[clave] != null) el.setAttribute(attr, dic[clave]);
      });
    });

    $$(".lang__btn").forEach(function (b) {
      b.setAttribute("aria-pressed", String(b.dataset.lang === lang));
    });
    actualizarContacto();

    try { localStorage.setItem("idioma", lang); } catch (e) { /* ignorar */ }
  }

  $$(".lang__btn").forEach(function (btn) {
    btn.addEventListener("click", function () { traducir(btn.dataset.lang); });
  });

  /* ------------------------------------------------------------------
     2. WhatsApp
     ------------------------------------------------------------------ */
  /* Pone el número con espacios, como se escribe de toda la vida:
     34645764616 → +34 645 76 46 16 */
  function telefonoLegible(numero) {
    var m = String(numero).match(/^(\d{2})(\d{3})(\d{2})(\d{2})(\d{2})$/);
    return m ? "+" + m[1] + " " + m[2] + " " + m[3] + " " + m[4] + " " + m[5] : "+" + numero;
  }

  function actualizarContacto() {
    var dic = I18N[idiomaActual] || {};
    var texto = encodeURIComponent(dic["wa.mensaje"] || "");
    var url = "https://wa.me/" + CONFIG.whatsapp + (texto ? "?text=" + texto : "");

    var flotante = $("#wa-float");
    if (flotante) flotante.href = url;

    var enlaceWa = $("#wa-link-inline");
    if (enlaceWa) {
      enlaceWa.href = url;
      enlaceWa.textContent = telefonoLegible(CONFIG.whatsapp);
    }

    var enlaceEmail = $("#enlace-email");
    if (enlaceEmail) {
      enlaceEmail.href = "mailto:" + CONFIG.email;
      enlaceEmail.textContent = CONFIG.email;
    }
  }

  /* ------------------------------------------------------------------
     3. Cabecera y menú móvil
     ------------------------------------------------------------------ */
  var header = $("#header");
  var burger = $("#burger");

  var botonWa = $("#wa-float");

  function alScroll() {
    if (header) header.classList.toggle("is-stuck", window.scrollY > 40);
    /* El botón de WhatsApp espera a que se pase la portada */
    if (botonWa) botonWa.classList.toggle("is-visible", window.scrollY > window.innerHeight * 0.6);
  }
  window.addEventListener("scroll", alScroll, { passive: true });
  alScroll();

  /* De dónde cuelga todo. En la web suelta es el <body>; dentro de
     WordPress es el <div id="cfm-web">, porque empaquetar.py encierra ahí
     todas las reglas de estilo y convierte «body.nav-open» en
     «#cfm-web.nav-open». Puesta la clase en el <body>, dentro de WordPress
     no la ve ninguna regla: se pulsaba el menú y no pasaba nada. */
  var RAIZ = document.getElementById("cfm-web") || document.body;

  function cerrarMenu() {
    RAIZ.classList.remove("nav-open");
    document.body.style.overflow = "";
    if (burger) {
      burger.setAttribute("aria-expanded", "false");
      burger.setAttribute("aria-label", (I18N[idiomaActual] || {})["nav.abrir"] || "Abrir menú");
    }
  }

  if (burger) {
    burger.addEventListener("click", function () {
      var abierto = RAIZ.classList.toggle("nav-open");
      /* El «overflow: hidden» del CSS cuelga del contenedor, y un div no
         es quien manda sobre el desplazamiento de la página: se bloquea
         aquí, igual que hace la lupa de la galería. */
      document.body.style.overflow = abierto ? "hidden" : "";
      burger.setAttribute("aria-expanded", String(abierto));
      var dic = I18N[idiomaActual] || {};
      burger.setAttribute("aria-label", abierto ? (dic["nav.cerrar"] || "Cerrar menú") : (dic["nav.abrir"] || "Abrir menú"));
    });
  }

  $$(".nav__link").forEach(function (a) {
    a.addEventListener("click", cerrarMenu);
  });

  /* ------------------------------------------------------------------
     4. Enlace activo según la sección visible
     ------------------------------------------------------------------ */
  var secciones = $$("main section[id]");
  var enlaces = {};
  $$(".nav__link").forEach(function (a) {
    enlaces[a.getAttribute("href").slice(1)] = a;
  });

  if ("IntersectionObserver" in window && secciones.length) {
    var obsNav = new IntersectionObserver(function (entradas) {
      entradas.forEach(function (e) {
        var a = enlaces[e.target.id];
        if (a) a.setAttribute("aria-current", e.isIntersecting ? "true" : "false");
      });
    }, { rootMargin: "-45% 0px -50% 0px" });
    secciones.forEach(function (s) { obsNav.observe(s); });
  }

  /* ------------------------------------------------------------------
     5. Animaciones de entrada
     ------------------------------------------------------------------ */
  var reveals = $$(".reveal");
  if ("IntersectionObserver" in window && reveals.length) {
    var obsReveal = new IntersectionObserver(function (entradas, obs) {
      entradas.forEach(function (e) {
        if (e.isIntersecting) {
          e.target.classList.add("is-visible");
          obs.unobserve(e.target);
        }
      });
    }, { rootMargin: "0px 0px -10% 0px", threshold: 0.08 });
    reveals.forEach(function (el) { obsReveal.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add("is-visible"); });
  }

  /* ------------------------------------------------------------------
     7. Pestañas de obra publicada
     ------------------------------------------------------------------ */
  var tabs = $$(".tab");
  tabs.forEach(function (tab) {
    tab.addEventListener("click", function () {
      tabs.forEach(function (t) {
        var activo = t === tab;
        t.setAttribute("aria-selected", String(activo));
        var panel = document.getElementById(t.getAttribute("aria-controls"));
        if (panel) {
          panel.hidden = !activo;
          if (activo) {
            $$(".reveal", panel).forEach(function (el) { el.classList.add("is-visible"); });
          }
        }
      });
    });

    tab.addEventListener("keydown", function (e) {
      if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;
      var i = tabs.indexOf(tab);
      var siguiente = tabs[(i + (e.key === "ArrowRight" ? 1 : tabs.length - 1)) % tabs.length];
      siguiente.focus();
      siguiente.click();
    });
  });

  /* ------------------------------------------------------------------
     8. Galería con lightbox
     ------------------------------------------------------------------ */
  var items = $$(".galeria__item");
  var lb = $("#lightbox");
  var lbImg = $("#lb-img");
  var indice = 0;
  var ultimoFoco = null;

  function abrirLB(i) {
    if (!lb || !items.length) return;
    indice = (i + items.length) % items.length;
    var img = items[indice].querySelector("img");
    lbImg.src = img.currentSrc || img.src;
    lbImg.alt = img.alt || (I18N[idiomaActual] || {})["galeria.alt"] || "";
    lb.classList.add("is-open");
    lb.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
    $("#lb-close").focus();
  }

  function cerrarLB() {
    if (!lb) return;
    lb.classList.remove("is-open");
    lb.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
    if (ultimoFoco) ultimoFoco.focus();
  }

  items.forEach(function (item, i) {
    item.addEventListener("click", function () {
      ultimoFoco = item;
      abrirLB(i);
    });
  });

  if (lb) {
    $("#lb-close").addEventListener("click", cerrarLB);
    $("#lb-prev").addEventListener("click", function (e) { e.stopPropagation(); abrirLB(indice - 1); });
    $("#lb-next").addEventListener("click", function (e) { e.stopPropagation(); abrirLB(indice + 1); });
    lb.addEventListener("click", function (e) { if (e.target === lb) cerrarLB(); });
  }

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      if (lb && lb.classList.contains("is-open")) cerrarLB();
      if (RAIZ.classList.contains("nav-open")) cerrarMenu();
    }
    if (lb && lb.classList.contains("is-open")) {
      if (e.key === "ArrowLeft")  abrirLB(indice - 1);
      if (e.key === "ArrowRight") abrirLB(indice + 1);
    }
  });

  /* ------------------------------------------------------------------
     9. Vídeos
     ------------------------------------------------------------------
     Hasta que alguien pulsa, en la página solo hay una imagen. Así la
     visita no arrastra megas de vídeo que quizá nadie vea.

     Admite las dos formas: data-src para un archivo propio y data-yt
     para un vídeo de YouTube, por si algún día se enlaza alguno.
     ------------------------------------------------------------------ */
  function reproducir(frame) {
    var propio = frame.dataset.src;
    var yt = frame.dataset.yt;
    var etiqueta = frame.getAttribute("aria-label") || "";

    if (propio) {
      var video = document.createElement("video");
      /* En iPhone, sin esto el vídeo se abre a pantalla completa él solo.
         Hay que ponerlo ANTES de la fuente, o no lo tiene en cuenta. */
      video.playsInline = true;
      video.setAttribute("playsinline", "");
      video.setAttribute("webkit-playsinline", "");
      video.controls = true;
      video.preload = "auto";
      video.setAttribute("aria-label", etiqueta);
      video.src = propio;
      frame.innerHTML = "";
      frame.appendChild(video);
      /* La orden de reproducir va dentro del mismo toque que la ha pedido:
         es lo que hace que el navegador la dé por autorizada. */
      var intento = video.play();
      if (intento && intento.catch) {
        intento.catch(function () { /* si se niega, quedan sus controles */ });
      }
      return;
    }

    if (yt && yt.indexOf("VIDEO_ID") !== 0) {
      var iframe = document.createElement("iframe");
      iframe.src = "https://www.youtube-nocookie.com/embed/" + yt + "?autoplay=1&rel=0";
      iframe.title = etiqueta;
      iframe.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture";
      iframe.allowFullscreen = true;
      frame.innerHTML = "";
      frame.appendChild(iframe);
    }
  }

  $$(".video__frame").forEach(function (frame) {
    frame.addEventListener("click", function () { reproducir(frame); }, { once: true });
  });

  /* Fondo en movimiento de la portada.
     ------------------------------------------------------------------
     Quien reproduce es el propio navegador, por los atributos del
     marcado: autoplay + muted + playsinline. Esto de aquí no arranca
     nada que no arrancara ya solo; solo se ocupa de los casos en que el
     navegador se echa atrás.

     En el móvil hay dos situaciones en las que se niega y no hay código
     que lo evite: el modo de bajo consumo del iPhone y el ahorro de datos
     de Android. Para esas, se reintenta con el primer gesto de la
     persona, que cuenta como permiso. Y si ni así, queda el póster, que
     es el primer fotograma del vídeo: no se ve ningún hueco.
     ------------------------------------------------------------------ */
  (function () {
    var fondo = $("#portada-fondo");
    if (!fondo) return;

    /* Quien ha pedido menos animación en su sistema se queda con el
       póster. Es una preferencia de accesibilidad, no un obstáculo
       técnico que haya que sortear. */
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      fondo.removeAttribute("autoplay");
      fondo.preload = "none";
      return;
    }

    /* Como propiedades, no solo como atributos: si un plugin del gestor de
       contenidos toca el marcado, los atributos pueden perderse, y sin
       silenciar no hay reproducción automática que valga. */
    fondo.muted = true;
    fondo.defaultMuted = true;
    fondo.playsInline = true;
    fondo.loop = true;

    var GESTOS = ["touchstart", "pointerdown", "click", "scroll", "keydown"];
    var esperando = false;

    function intentar() {
      var r = fondo.play();
      if (r && r.catch) r.catch(esperarAlGesto);
    }

    /* Un toque dispara touchstart, pointerdown y click: hay que
       desengancharlos todos a la primera o se intenta tres veces. */
    function esperarAlGesto() {
      if (esperando) return;
      esperando = true;
      GESTOS.forEach(function (ev) {
        window.addEventListener(ev, unaVez, { passive: true });
      });
    }

    function unaVez() {
      esperando = false;
      GESTOS.forEach(function (ev) { window.removeEventListener(ev, unaVez); });
      var r = fondo.play();
      if (r && r.catch) r.catch(function () { /* queda el póster */ });
    }

    /* Por si el navegador no llegó a arrancarlo por su cuenta */
    if (fondo.paused) intentar();
    fondo.addEventListener("canplay", function () {
      if (fondo.paused) intentar();
    });

    /* Al volver a la pestaña, algunos móviles lo dejan parado */
    document.addEventListener("visibilitychange", function () {
      if (!document.hidden && fondo.paused) intentar();
    });
  })();

  /* ------------------------------------------------------------------
     11. Ancho real de la ventana
     ------------------------------------------------------------------
     Solo hace falta cuando la web va incrustada en otra página, como en
     un bloque de WordPress: allí el CSS la saca a todo lo ancho y
     necesita saber cuánto mide la ventana sin la barra de
     desplazamiento. Suelto en su propia página no molesta.
     ------------------------------------------------------------------ */
  (function () {
    var raiz = document.getElementById("cfm-web");
    if (!raiz) return;

    function medir() {
      raiz.style.setProperty("--ancho-real", document.documentElement.clientWidth + "px");
    }
    medir();
    window.addEventListener("resize", medir, { passive: true });
    window.addEventListener("orientationchange", medir);
  })();

  /* ------------------------------------------------------------------
     12. Año del pie
     ------------------------------------------------------------------ */
  var year = $("#year");
  if (year) year.textContent = String(new Date().getFullYear());

  /* ------------------------------------------------------------------
     13. Arranque
     ------------------------------------------------------------------ */
  traducir(idiomaInicial());

})();
