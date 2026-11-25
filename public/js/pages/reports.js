function exportReportsTableToExcel() {
    const table = document.getElementById('reports-table');
    if (!table) return;

    const rows = [];
    const headers = [t('Mercado'), t('Cliente'), t('Campaña'), t('Preguntas'), 'DSPs', t('Fecha Fin'), t('Estado')];
    rows.push(headers);

    const trs = table.querySelectorAll('tbody tr');
    trs.forEach(tr => {
        const tds = tr.querySelectorAll('td');
        if (tds.length >= 7) {
            const rowData = [
                tds[0].innerText.trim(),
                tds[1].innerText.trim(),
                tds[2].innerText.trim(),
                tds[3].innerText.trim(),
                tds[4].innerText.trim(),
                tds[5].innerText.trim(),
                tds[6].innerText.trim()
            ];
            rows.push(rowData);
        }
    });

    if (rows.length <= 1) {
        alert(t('No hay datos disponibles para exportar.'));
        return;
    }

    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.aoa_to_sheet(rows);

    // Styling header row
    const range = XLSX.utils.decode_range(ws['!ref']);
    for (let C = range.s.c; C <= range.e.c; ++C) {
        const cellRef = XLSX.utils.encode_cell({ r: 0, c: C });
        if (!ws[cellRef]) continue;
        ws[cellRef].s = {
            fill: { fgColor: { rgb: "000050" } },
            font: { color: { rgb: "FFFFFF" }, bold: true, name: "Calibri" },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }

    ws['!cols'] = [
        { wch: 18 },
        { wch: 22 },
        { wch: 35 },
        { wch: 14 },
        { wch: 22 },
        { wch: 18 },
        { wch: 16 }
    ];

    XLSX.utils.book_append_sheet(wb, ws, "Reporte_BrandLift");
    const filename = `Reporte_BrandLift_${new Date().toISOString().slice(0,10)}.xlsx`;
    XLSX.writeFile(wb, filename);
}
