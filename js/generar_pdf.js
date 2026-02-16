/*
  Función que obtiene los canvas y las graficas de los tabs de cada prueba para insertarlos 
  en un archivo pdf y abrirlo en una ventana del navegador
*/

async function pdf(nombre_completo_param) {
  const { jsPDF } = window.jspdf;

  Swal.fire({
    title: "Generando PDF...",
    html: "Por favor espera un momento",
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading(),
  });

  try {
    // Datos que mandaste desde PHP (si existen)
    const meta = window.__PDF_DATA__ || {};
    const nombre_completo = nombre_completo_param || meta.nombre || "Aspirante";

    // --- Helpers ---
    const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

    async function loadImageAsDataURL(src) {
      return new Promise((resolve, reject) => {
        const img = new Image();
        img.crossOrigin = "anonymous";
        img.onload = () => {
          const c = document.createElement("canvas");
          c.width = img.naturalWidth;
          c.height = img.naturalHeight;
          const ctx = c.getContext("2d");
          ctx.drawImage(img, 0, 0);
          resolve(c.toDataURL("image/png", 1.0));
        };
        img.onerror = reject;
        img.src = src;
      });
    }

    //Abrir las Tabs para sacar contenido
    function getActiveTabId() {
      const activeBtn = document.querySelector(".nav-tabs .nav-link.active");
      return activeBtn ? activeBtn.id : null;
    }
    //Actualizar el Tab
    async function showTab(tabButtonId) {
      const btn = document.getElementById(tabButtonId);
      if (!btn) return;
      const tab = bootstrap.Tab.getOrCreateInstance(btn);
      tab.show();
      await sleep(250);
    }

    function addHeader(pdf, pageWidth, marginX, y, logoDataUrl) {
      // logo
      if (logoDataUrl) {
        // ajusta tamaño del logo en mm
        pdf.addImage(logoDataUrl, "PNG", marginX, 10, 18, 18);
      }

      // título
      pdf.setFont("helvetica", "bold");
      pdf.setFontSize(14);
      pdf.text("Perfiles de comportamiento", pageWidth / 2, 18, {
        align: "center",
      });

      // subtítulo
      pdf.setFont("helvetica", "normal");
      pdf.setFontSize(10);
      const usuario = meta.usuario ? ` | Usuario: ${meta.usuario}` : "";
      const puesto = meta.puesto ? ` | Puesto: ${meta.puesto}` : "";
      pdf.text(
        `Nombre: ${nombre_completo}${usuario}${puesto}`,
        pageWidth / 2,
        25,
        { align: "center" },
      );

      // línea separadora
      pdf.setDrawColor(200);
      pdf.line(marginX, 30, pageWidth - marginX, 30);
    }

    function addFooter(
      pdf,
      pageWidth,
      pageHeight,
      marginX,
      pageNum,
      totalPages,
    ) {
      const fecha = new Date().toLocaleString();
      pdf.setDrawColor(220);
      pdf.line(marginX, pageHeight - 15, pageWidth - marginX, pageHeight - 15);

      pdf.setFontSize(9);
      pdf.setTextColor(120);

      pdf.text(`Generado: ${fecha}`, marginX, pageHeight - 8);
      pdf.text(
        `Página ${pageNum} de ${totalPages}`,
        pageWidth - marginX,
        pageHeight - 8,
        { align: "right" },
      );

      // reset color
      pdf.setTextColor(0);
    }

    function addSectionTitle(pdf, title, marginX, y) {
      pdf.setFont("helvetica", "bold");
      pdf.setFontSize(12);
      pdf.text(title, marginX, y);
      pdf.setFont("helvetica", "normal");
    }

    function canvasToImageData(canvasId) {
      const canvas = document.getElementById(canvasId);
      if (!canvas) return null;
      return canvas.toDataURL("image/png", 1.0);
    }

    function drawImageFitted(pdf, imgData, x, y, w, h) {
      if (!imgData) return;
      pdf.addImage(imgData, "PNG", x, y, w, h);
    }

    function drawCanvasContain(pdf, canvasId, x, y, w, h) {
      const canvas = document.getElementById(canvasId);
      if (!canvas) return;

      const imgData = canvas.toDataURL("image/png", 1.0);

      const cw = canvas.width; // tamaño real del bitmap
      const ch = canvas.height;
      if (!cw || !ch) return;

      const canvasRatio = cw / ch;
      const boxRatio = w / h;

      let dw = w,
        dh = h;

      if (canvasRatio > boxRatio) {
        // el canvas es "más ancho" -> ajusta por ancho
        dh = w / canvasRatio;
      } else {
        // el canvas es "más alto" -> ajusta por alto
        dw = h * canvasRatio;
      }

      const dx = x + (w - dw) / 2;
      const dy = y + (h - dh) / 2;

      pdf.addImage(imgData, "PNG", dx, dy, dw, dh);
    }

    // --- PDF base (A4 vertical) ---
    const pdf = new jsPDF({ orientation: "p", unit: "mm", format: "a4" });
    const pageWidth = pdf.internal.pageSize.getWidth();
    const pageHeight = pdf.internal.pageSize.getHeight();
    const marginX = 12;

    // Carga logo (ruta relativa de página)
    let logoDataUrl = null;
    try {
      logoDataUrl = await loadImageAsDataURL("img/logo.png");
    } catch (e) {
      // si falla el logo, no detenemos el PDF
      logoDataUrl = null;
    }

    // Guardar tab activo para regresarlo al final
    const activeTab = getActiveTabId();

    // =========================
    // PÁGINA 1: CLEAVER
    // =========================
    await showTab("cleaver-tab");
    await sleep(200);

    addHeader(pdf, pageWidth, marginX, 10, logoDataUrl);
    addSectionTitle(pdf, "Cleaver: Gráficas", marginX, 37);

    // Grid 2x2 en A4 vertical
    const boxW = (pageWidth - marginX * 2 - 8) / 2; // 2 columnas, gap 8
    const boxH = 60; // alto aprox
    const startY = 45;
    const gap = 8;

    const cleaverCharts = [
      { id: "graficaHumano", title: "Perfil Factor Humano (FH)" },
      { id: "graficaDiario", title: "Comportamiento Diario (T)" },
      { id: "graficaMotivacion", title: "Motivación (M)" },
      { id: "graficaPresion", title: "Conducta Bajo Presión (L)" },
    ];

    cleaverCharts.forEach((c, i) => {
      const col = i % 2;
      const row = Math.floor(i / 2);
      const x = marginX + col * (boxW + gap);
      const y = startY + row * (boxH + 18);

      pdf.setFontSize(10);
      pdf.text(c.title, x + boxW / 2, y, { align: "center" });

      const img = canvasToImageData(c.id);
      drawCanvasContain(pdf, c.id, x, y + 3, boxW, boxH);
    });

    // =========================
    // PÁGINA 2: 16PF
    // =========================
    pdf.addPage();
    await showTab("pf16-tab");
    await sleep(250);

    addHeader(pdf, pageWidth, marginX, 10, logoDataUrl);
    addSectionTitle(pdf, "16PF: Perfil y Estenes", marginX, 40);

    // Gráfica 16PF
    const img16 = canvasToImageData("grafica16pf");

    // Zona gráfica
    const gX = marginX;
    const gY = 45;
    const gW = pageWidth - marginX * 2;
    const gH = 55;

    pdf.setFontSize(10);
    pdf.text("Gráfica 16PF (Estenes 1-10)", marginX, gY);
    drawImageFitted(pdf, img16, gX, gY + 3, gW, gH);

    // Tabla 16PF (dibujada en PDF)
    const tableY = gY + gH + 15;

    pdf.setFontSize(10);
    pdf.text("Tabla de Estenes (16PF)", marginX, tableY);

    // Encabezados
    let y = tableY + 6;
    pdf.setFontSize(9);
    pdf.setFont("helvetica", "bold");
    pdf.text("Factor", marginX, y);
    pdf.text("Descripción", marginX + 20, y);
    pdf.text("Esten", pageWidth - marginX - 10, y, { align: "right" });
    pdf.setFont("helvetica", "normal");

    y += 4;
    pdf.setDrawColor(220);
    pdf.line(marginX, y, pageWidth - marginX, y);
    y += 4;

    const estenes16 = meta.estenes16 || {};
    const desc16 = meta.desc16 || {};

    // imprime filas (si no caben, agrega otra página)
    const rowH = 5;
    const bottomLimit = pageHeight - 22; // deja espacio para footer

    Object.keys(estenes16).forEach((factor) => {
      const esten = estenes16[factor] ?? 0;
      const desc = desc16[factor] ?? "-";

      // salto de página
      if (y + rowH > bottomLimit) {
        pdf.addPage();
        addHeader(pdf, pageWidth, marginX, 10, logoDataUrl);
        y = 45;
      }

      pdf.text(String(factor), marginX, y);
      // recortar descripción a ancho razonable
      const maxDescWidth = pageWidth - marginX * 2 - 40;
      const descLines = pdf.splitTextToSize(desc, maxDescWidth);
      pdf.text(descLines, marginX + 20, y);

      pdf.text(String(esten), pageWidth - marginX - 10, y, { align: "right" });

      // aumenta y según líneas usadas
      y += rowH * Math.max(1, descLines.length);
    });

    // ===== 2º ORDEN  =====
    const img16pf2 = canvasToImageData("grafica16pf2");
    const factores2 = meta.factores2 || {};

    const labels2 = ["An", "Ex", "So", "In"];
    const nombres2 = labels2.map((k) => factores2[k]?.nombre ?? k);
    const valores2 = labels2.map((k) => factores2[k]?.valor ?? 0);

    // si ya no cabe, nueva página
    if (y + 70 > bottomLimit) {
      pdf.addPage();
      addHeader(pdf, pageWidth, marginX, 10, logoDataUrl);
      y = 45;
    }

    addSectionTitle(pdf, "16PF: Factores de segundo orden", marginX, y);
    y += 6;

    // Tabla 2º orden
    pdf.setFontSize(9);
    pdf.setFont("helvetica", "bold");
    pdf.text("Sigla", marginX, y);
    pdf.text("Descripción", marginX + 18, y);
    pdf.text("Valor", pageWidth - marginX, y, { align: "right" });
    pdf.setFont("helvetica", "normal");

    y += 3;
    pdf.setDrawColor(220);
    pdf.line(marginX, y, pageWidth - marginX, y);
    y += 5;

    const rowH2 = 6;
    labels2.forEach((sigla, idx) => {
      const desc = nombres2[idx];
      const val = String(valores2[idx]);

      if (y + rowH2 > bottomLimit) {
        pdf.addPage();
        addHeader(pdf, pageWidth, marginX, 10, logoDataUrl);
        y = 45;
      }

      pdf.text(sigla, marginX, y);

      const maxDescWidth = pageWidth - marginX * 2 - 45;
      const descLines = pdf.splitTextToSize(desc, maxDescWidth);
      pdf.text(descLines, marginX + 18, y);

      pdf.text(val, pageWidth - marginX, y, { align: "right" });

      y += rowH2 * Math.max(1, descLines.length);
    });

    // Gráfica 2º orden
    y += 4;
    pdf.setFontSize(10);
    pdf.text("Gráfica 2º orden (1-10)", marginX, y);
    y += 3;

    const g2W = (pageWidth - marginX * 2) * 0.85;
    const g2X = marginX + (pageWidth - marginX * 2 - g2W) / 2; // centrado
    const g2H = 60;

    drawImageFitted(pdf, img16pf2, g2X, y, g2W, g2H);
    y += g2H + 8;

    // =========================
    // PÁGINA 3: Interpretación 16PF
    // =========================

    pdf.addPage();
    addHeader(pdf, pageWidth, marginX, 10, logoDataUrl);
    addSectionTitle(pdf, "16PF: Interpretación de resultados", marginX, 40);

    let y3 = 48;

    pdf.setFontSize(9);
    pdf.setFont("helvetica", "bold");
    pdf.text("Factor", marginX, y3);
    pdf.text("Esten", marginX + 20, y3);
    pdf.text("Nivel", marginX + 35, y3);
    pdf.text("Descripción", marginX + 55, y3);
    pdf.setFont("helvetica", "normal");

    y3 += 4;
    pdf.setDrawColor(220);
    pdf.line(marginX, y3, pageWidth - marginX, y3);
    y3 += 4;

    const interpretaciones = meta.interpretaciones16 || {};
    const bottomLimit3 = pageHeight - 22;

    Object.keys(interpretaciones).forEach((factor) => {
      const item = interpretaciones[factor];

      const esten = item.esten ?? 0;
      const nivel = item.nivel ?? "-";
      const desc = item.descripcion ?? "-";

      const descWidth = pageWidth - marginX * 2 - 60;
      const descLines = pdf.splitTextToSize(desc, descWidth);

      const rowHeight = 5 * Math.max(1, descLines.length);

      if (y3 + rowHeight > bottomLimit3) {
        pdf.addPage();
        addHeader(pdf, pageWidth, marginX, 10, logoDataUrl);
        y3 = 45;
      }

      pdf.text(String(factor), marginX, y3);
      pdf.text(String(esten), marginX + 20, y3);
      pdf.text(String(nivel), marginX + 35, y3);
      pdf.text(descLines, marginX + 55, y3);

      y3 += rowHeight;
    });

    // Regresar al tab que estaba activo
    if (activeTab) {
      await showTab(activeTab);
    }

    // Footer + paginación en TODAS las páginas
    const totalPages = pdf.getNumberOfPages();
    for (let p = 1; p <= totalPages; p++) {
      pdf.setPage(p);
      addFooter(pdf, pageWidth, pageHeight, marginX, p, totalPages);
    }

    Swal.close();

    // Abrir
    const blob = pdf.output("blob");
    const url = URL.createObjectURL(blob);
    const newWindow = window.open(url, "_blank");
    if (!newWindow) {
      Swal.fire({
        icon: "warning",
        title: "Popup bloqueado",
        text: "Permite ventanas emergentes y vuelve a intentar",
        confirmButtonText: "Entendido",
      });
    }
    setTimeout(() => URL.revokeObjectURL(url), 120000);
  } catch (error) {
    console.error("Error al generar PDF:", error);
    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo generar el PDF. Intenta nuevamente.",
    });
  }
}
