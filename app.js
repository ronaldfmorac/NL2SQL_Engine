/**
 * Frontend Logic for AI Report Generator
 * Project: NL2SQL Engine
 * Developer: Ronald Mora
 */

document.addEventListener('DOMContentLoaded', () => {
    // Elements
    const btnGenerate = document.getElementById('btnGenerate');
    const userInput = document.getElementById('userInput');
    const loader = document.getElementById('loader');
    const btnText = document.querySelector('.btn-text');
    const resultsSection = document.getElementById('resultsSection');
    const welcomeSection = document.getElementById('welcomeSection');
    const explanationText = document.getElementById('explanationText');
    const sqlCode = document.getElementById('sqlCode');
    const tableHead = document.getElementById('tableHead');
    const tableBody = document.getElementById('tableBody');
    const tableTitle = document.querySelector('#tableCard h3');
    const chartCard = document.getElementById('chartCard');
    const suggestions = document.querySelectorAll('.suggestion');
    const btnExportCSV = document.getElementById('btnExportCSV');
    const btnPrint = document.getElementById('btnPrint');

    let currentData = [];
    let currentChart = null;

    // --- Init ---
    loadSuggestions();

    // --- Core Functions ---

    /**
     * Fetch smart suggestions from API
     */
    async function loadSuggestions() {
        try {
            // Added cache-buster to ensure variety on reload
            const response = await fetch(`api.php?t=${Date.now()}`);
            const result = await response.json();

            if (result.status === 'success' && result.suggestions.length > 0) {
                const suggestionsContainer = document.querySelector('.prompt-suggestions');
                // Keep the "Sugerencias:" span
                const span = suggestionsContainer.querySelector('span');
                suggestionsContainer.innerHTML = '';
                suggestionsContainer.appendChild(span);

                result.suggestions.forEach(text => {
                    const btn = document.createElement('button');
                    btn.className = 'suggestion';
                    btn.textContent = text;
                    btn.addEventListener('click', () => {
                        userInput.value = text;
                        btnGenerate.click();
                    });
                    suggestionsContainer.appendChild(btn);
                });
            }
        } catch (error) {
            console.error('Error loading suggestions:', error);
        }
    }

    /**
     * Send prompt to API
     */
    async function generateReport(prompt) {
        if (!prompt.trim()) return;

        // UI Loading State
        toggleLoading(true);
        resultsSection.classList.add('hidden');
        welcomeSection.classList.add('hidden');

        try {
            const response = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ prompt: prompt })
            });

            const result = await response.json();

            if (result.status === 'success') {
                displayResults(result);
            } else {
                showError(result.message || 'Error desconocido al generar el reporte.');
            }
        } catch (error) {
            console.error('Fetch error:', error);
            showError('Error de conexión con el servidor.');
        } finally {
            toggleLoading(false);
        }
    }

    /**
     * Display the results in the UI
     */
    function displayResults(result) {
        currentData = result.data;
        resultsSection.classList.remove('hidden');

        // 1. Explanation & SQL
        explanationText.textContent = result.explanation; // Safer than innerHTML
        sqlCode.textContent = result.sql;

        // 2. Table & Title
        if (tableTitle && result.title) {
            // Using textContent for parts of the title to avoid XSS
            const icon = document.createElement('i');
            icon.className = 'fas fa-table';
            tableTitle.textContent = ''; // Clear
            tableTitle.appendChild(icon);
            tableTitle.appendChild(document.createTextNode(' ' + result.title));
        }
        renderTable(result.data);

        // 3. Chart
        if (result.data.length > 0 && result.vizType !== 'table') {
            renderChart(result.data, result.vizType);
            chartCard.classList.remove('hidden');
        } else {
            chartCard.classList.add('hidden');
        }

        // Scroll to results
        resultsSection.scrollIntoView({ behavior: 'smooth' });
    }

    /**
     * Render data in HTML Table
     */
    function renderTable(data) {
        tableHead.innerHTML = '';
        tableBody.innerHTML = '';

        if (data.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="100%" style="text-align:center">No se encontraron datos.</td></tr>';
            return;
        }

        // Headers
        const headers = Object.keys(data[0]);
        const rowHead = document.createElement('tr');
        headers.forEach(header => {
            const th = document.createElement('th');
            // User-friendly conversion for non-aliased technical names
            let friendlyName = header.replace(/COUNT\(\*\)/gi, 'CANTIDAD')
                .replace(/SUM\(/gi, 'TOTAL ')
                .replace(/AVG\(/gi, 'PROMEDIO ')
                .replace(/\)/g, '');

            th.textContent = friendlyName.toUpperCase();
            rowHead.appendChild(th);
        });
        tableHead.appendChild(rowHead);

        // Rows
        data.forEach(row => {
            const tr = document.createElement('tr');
            headers.forEach(header => {
                const td = document.createElement('td');
                td.textContent = row[header]; // Always use textContent
                tr.appendChild(td);
            });
            tableBody.appendChild(tr);
        });
    }

    /**
     * Render Chart using Chart.js
     */
    function renderChart(data, type) {
        if (currentChart) currentChart.destroy();

        const ctx = document.getElementById('resultChart').getContext('2d');
        const labels = data.map(row => Object.values(row)[0]); // First column as label
        const values = data.map(row => {
            // Find first numeric column
            const vals = Object.values(row).slice(1);
            const num = vals.find(v => !isNaN(v) && v !== null);
            return parseFloat(num) || 0;
        });

        const labelName = Object.keys(data[0])[1] || 'Valor';

        const chartConfig = {
            type: type === 'pie' ? 'pie' : (type === 'line' ? 'line' : 'bar'),
            data: {
                labels: labels,
                datasets: [{
                    label: labelName.replace(/_/g, ' '),
                    data: values,
                    backgroundColor: [
                        'rgba(79, 70, 229, 0.6)',
                        'rgba(16, 185, 129, 0.6)',
                        'rgba(245, 158, 11, 0.6)',
                        'rgba(239, 68, 68, 0.6)',
                        'rgba(139, 92, 246, 0.6)'
                    ],
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: type === 'pie',
                        labels: { color: '#94a3b8' }
                    }
                },
                scales: type === 'pie' ? {} : {
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#94a3b8' },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        ticks: { color: '#94a3b8' },
                        grid: { display: false }
                    }
                }
            }
        };

        currentChart = new Chart(ctx, chartConfig);
    }

    // --- Helpers ---

    function toggleLoading(isLoading) {
        btnGenerate.disabled = isLoading;
        if (isLoading) {
            loader.style.display = 'block';
            btnText.style.opacity = '0';
        } else {
            loader.style.display = 'none';
            btnText.style.opacity = '1';
        }
    }

    function showError(message) {
        alert('⚠️ ' + message);
        welcomeSection.classList.remove('hidden');
    }

    function exportToCSV() {
        if (currentData.length === 0) return;

        // Prepare CSV Headers
        const headers = Object.keys(currentData[0]);
        const csvHeader = headers.join(',') + '\n';

        // Prepare CSV Rows (Handling quotes for CSV safety)
        const csvRows = currentData.map(row => {
            return headers.map(header => {
                let cell = row[header] === null ? '' : String(row[header]);
                cell = cell.replace(/"/g, '""'); // Escape double quotes
                if (cell.search(/("|,|\n)/g) >= 0) {
                    cell = `"${cell}"`; // Quote cells with special chars
                }
                return cell;
            }).join(',');
        });

        const csvContent = csvHeader + csvRows.join('\n');

        // Create Blob and Download
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.setAttribute("href", url);
        link.setAttribute("download", "reporte_ai.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    // --- Event Listeners ---

    btnGenerate.addEventListener('click', () => {
        generateReport(userInput.value);
    });

    suggestions.forEach(btn => {
        btn.addEventListener('click', () => {
            userInput.value = btn.textContent;
            generateReport(btn.textContent);
        });
    });

    btnExportCSV.addEventListener('click', exportToCSV);

    btnPrint.addEventListener('click', () => {
        // Small delay to let browser finish internal style applications
        setTimeout(() => {
            window.print();
        }, 100);
    });

    // Handle Enter key in textarea
    userInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            generateReport(userInput.value);
        }
    });
});
