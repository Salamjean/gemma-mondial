//[Data Table Javascript]

//Project:	CRMi - Responsive Admin Template
//Primary use:   Used only for the Data Table

$(function () {
    "use strict";

    $('#example1').DataTable();
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
      
    });

	var excelFcfaCols = {};

	function extractFcfaNumber(data, node) {
		var rawText = '';
		if (node && node.cloneNode) {
			var clone = node.cloneNode(true);
			var struck = clone.querySelectorAll('.text-decoration-line-through, del, s');
			for (var i = 0; i < struck.length; i++) {
				if (struck[i].parentNode) {
					struck[i].parentNode.removeChild(struck[i]);
				}
			}
			rawText = (clone.textContent || clone.innerText || '').trim();
		} else {
			rawText = $('<div>').html(data).text().trim();
		}

		if (!/F\s*CFA/i.test(rawText)) {
			return null;
		}

		var cleaned = rawText
			.replace(/F\s*CFA/gi, '')
			.replace(/[\s\u00A0\u202F]/g, '')
			.replace(',', '.')
			.trim();

		if (/^-?\d+(\.\d+)?$/.test(cleaned)) {
			return cleaned;
		}

		var match = rawText.match(/-?\d[\d\s\u00A0\u202F]*(?:[.,]\d+)?/);
		if (match) {
			var extracted = match[0].replace(/[\s\u00A0\u202F]/g, '').replace(',', '.');
			if (/^-?\d+(\.\d+)?$/.test(extracted)) {
				return extracted;
			}
		}

		return null;
	}

	function excelColLetter(colIndex) {
		var letter = '';
		var n = colIndex;
		while (n >= 0) {
			letter = String.fromCharCode((n % 26) + 65) + letter;
			n = Math.floor(n / 26) - 1;
		}
		return letter;
	}

	$('#example').DataTable( {
		dom: 'Bfrtip',
		buttons: [
			{
				extend: 'csvHtml5',
				exportOptions: {
					columns: function (idx, data, node) {
						var headerText = ($(node).text() || '').trim().toLowerCase();
						return headerText !== 'action' && headerText !== 'actions' && headerText !== 'photo';
					},
					format: {
						body: function (data, row, column, node) {
							var num = extractFcfaNumber(data, node);
							return num !== null ? num : $('<div>').html(data).text().trim();
						}
					}
				}
			},
			{
				extend: 'excelHtml5',
				exportOptions: {
					columns: function (idx, data, node) {
						var headerText = ($(node).text() || '').trim().toLowerCase();
						return headerText !== 'action' && headerText !== 'actions' && headerText !== 'photo';
					},
					format: {
						header: function (data, column) {
							if (column === 0) {
								excelFcfaCols = {};
							}
							return $('<div>').html(data).text().trim();
						},
						body: function (data, row, column, node) {
							var num = extractFcfaNumber(data, node);
							if (num !== null) {
								excelFcfaCols[column] = true;
								return num;
							}
							return $('<div>').html(data).text().trim();
						}
					}
				},
				customize: function (xlsx) {
					var fcfaIndices = Object.keys(excelFcfaCols)
						.map(function (k) { return parseInt(k, 10); })
						.sort(function (a, b) { return a - b; });

					if (fcfaIndices.length === 0) {
						return;
					}

					var sheet = xlsx.xl.worksheets['sheet1.xml'];
					var ns = sheet.documentElement.namespaceURI || 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
					var sheetData = sheet.getElementsByTagName('sheetData')[0];
					if (!sheetData) {
						return;
					}

					var rows = sheetData.getElementsByTagName('row');
					if (rows.length < 2) {
						return;
					}

					// Repérer la ligne d'en-tête (en sautant la ligne de titre éventuelle qui n'a qu'1 cellule)
					var headerRow = rows[0];
					if (rows.length > 1 && rows[0].getElementsByTagName('c').length === 1 && rows[1].getElementsByTagName('c').length > 1) {
						headerRow = rows[1];
					}

					var headerRowNum = parseInt(headerRow.getAttribute('r'), 10);
					var firstDataRow = headerRowNum + 1;
					var lastDataRow = parseInt(rows[rows.length - 1].getAttribute('r'), 10);

					if (lastDataRow < firstDataRow) {
						return;
					}

					// Ajouter "(FCFA)" dans l'en-tête des colonnes numériques si non présent
					var headerCells = headerRow.getElementsByTagName('c');
					for (var h = 0; h < headerCells.length; h++) {
						var cellRef = headerCells[h].getAttribute('r') || '';
						var cellCol = cellRef.replace(/\d+$/, '');
						for (var f = 0; f < fcfaIndices.length; f++) {
							if (excelColLetter(fcfaIndices[f]) === cellCol) {
								var tNodes = headerCells[h].getElementsByTagName('t');
								if (tNodes.length > 0 && !/FCFA/i.test(tNodes[0].textContent || '')) {
									tNodes[0].textContent = (tNodes[0].textContent || '').trim() + ' (FCFA)';
								}
							}
						}
					}

					// Pré-calculer les sommes pour chaque colonne FCFA
					var colSums = {};
					for (var s = 0; s < fcfaIndices.length; s++) {
						colSums[excelColLetter(fcfaIndices[s])] = 0;
					}

					for (var r = 0; r < rows.length; r++) {
						var rNum = parseInt(rows[r].getAttribute('r'), 10);
						if (rNum < firstDataRow || rNum > lastDataRow) {
							continue;
						}
						var cells = rows[r].getElementsByTagName('c');
						for (var c = 0; c < cells.length; c++) {
							var ref = cells[c].getAttribute('r') || '';
							var col = ref.replace(/\d+$/, '');
							if (colSums.hasOwnProperty(col)) {
								var vNode = cells[c].getElementsByTagName('v')[0];
								var val = vNode ? parseFloat(vNode.textContent) : NaN;
								if (!isNaN(val)) {
									colSums[col] += val;
								}
							}
						}
					}

					// Créer la ligne TOTAL avec formules Excel =SUM(...)
					var totalRowNum = lastDataRow + 1;
					var totalRow = sheet.createElementNS(ns, 'row');
					totalRow.setAttribute('r', String(totalRowNum));

					if (fcfaIndices[0] !== 0) {
						var labelCell = sheet.createElementNS(ns, 'c');
						labelCell.setAttribute('r', 'A' + totalRowNum);
						labelCell.setAttribute('t', 'inlineStr');
						labelCell.setAttribute('s', '2');
						var isNode = sheet.createElementNS(ns, 'is');
						var tNode = sheet.createElementNS(ns, 't');
						tNode.textContent = 'TOTAL';
						isNode.appendChild(tNode);
						labelCell.appendChild(isNode);
						totalRow.appendChild(labelCell);
					}

					for (var idx = 0; idx < fcfaIndices.length; idx++) {
						var colL = excelColLetter(fcfaIndices[idx]);
						var sumCell = sheet.createElementNS(ns, 'c');
						sumCell.setAttribute('r', colL + totalRowNum);
						sumCell.setAttribute('s', '2');

						var fNode = sheet.createElementNS(ns, 'f');
						fNode.textContent = 'SUM(' + colL + firstDataRow + ':' + colL + lastDataRow + ')';
						sumCell.appendChild(fNode);

						var vSumNode = sheet.createElementNS(ns, 'v');
						vSumNode.textContent = String(Math.round(colSums[colL] * 100) / 100);
						sumCell.appendChild(vSumNode);

						totalRow.appendChild(sumCell);
					}

					sheetData.appendChild(totalRow);

					// Mettre à jour la balise <dimension> si présente pour inclure la ligne TOTAL
					var dimNode = sheet.getElementsByTagName('dimension')[0];
					if (dimNode && dimNode.getAttribute('ref')) {
						dimNode.setAttribute('ref', dimNode.getAttribute('ref').replace(/(\d+)$/, String(totalRowNum)));
					}
				}
			},
			'print'
		],
        language: {
            url: "{{ asset('assets/src/plug-ins/1.11.5/i18n/fr-FR.json') }}",
        },
        order: [[1, "desc"]]
	} );

	$('#tickets').DataTable({
	  'paging'      : true,
	  'lengthChange': true,
	  'searching'   : true,
	  'ordering'    : true,
	  'info'        : true,
	  'autoWidth'   : false,
	});

	$('#productorder').DataTable({
	  'paging'      : true,
	  'lengthChange': true,
	  'searching'   : true,
	  'ordering'    : true,
	  'info'        : true,
	  'autoWidth'   : false,
	});


	$('#complex_header').DataTable();

	//--------Individual column searching

    // Setup - add a text input to each footer cell
    $('#example5 tfoot th').each( function () {
        var title = $(this).text();
        $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
    } );

    // DataTable
    var table = $('#example5').DataTable();

    // Apply the search
    table.columns().every( function () {
        var that = this;

        $( 'input', this.footer() ).on( 'keyup change', function () {
            if ( that.search() !== this.value ) {
                that
                    .search( this.value )
                    .draw();
            }
        } );
    } );


	//---------------Form inputs
	var table = $('#example6').DataTable();

    $('#data-update').click( function() {
        var data = table.$('input, select').serialize();
        alert(
            "The following data would have been submitted to the server: \n\n"+
            data.substr( 0, 120 )+'...'
        );
        return false;
    } );




  }); // End of use strict
