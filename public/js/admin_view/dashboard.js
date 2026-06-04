document.addEventListener('DOMContentLoaded', () => {
    // Add custom interaction sound to export button
    const exportBtn = document.querySelector('.export-btn');
    if (exportBtn) {
        exportBtn.addEventListener('click', () => {
            if (typeof window.playSfx === 'function') {
                window.playSfx('confirm');
            }
            if (typeof window.logTerminal === 'function') {
                window.logTerminal("EXPORT REQUEST RESOLVED: CSV COMPILED AND DOWNLOADED.");
            }
        });
    }

    // -------------------------------------------------------------
    // Access Mode (Registered vs. Guest) Line Chart
    // -------------------------------------------------------------
    const isRegistered = !!localStorage.getItem('playerName');
    let registeredCount = 1248;
    let guestCount = 472;

    if (isRegistered) {
        registeredCount++;
    } else {
        guestCount++;
    }

    const accessCtx = document.getElementById('access-line-chart');
    if (accessCtx && typeof Chart !== 'undefined') {
        new Chart(accessCtx, {
            type: 'line',
            data: {
                labels: ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'],
                datasets: [
                    {
                        label: 'REGISTERED ACCOUNTS',
                        data: [1120, 1145, 1180, 1205, 1220, 1235, registeredCount],
                        borderColor: '#00ffd5',
                        borderWidth: 2,
                        pointBackgroundColor: '#041614',
                        pointBorderColor: '#00ffd5',
                        pointHoverBackgroundColor: '#00ffd5',
                        pointHoverBorderColor: '#041614',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0,
                        fill: false
                    },
                    {
                        label: 'GUEST SESSIONS',
                        data: [380, 420, 390, 415, 440, 465, guestCount],
                        borderColor: '#ffaa00',
                        borderWidth: 2,
                        pointBackgroundColor: '#041614',
                        pointBorderColor: '#ffaa00',
                        pointHoverBackgroundColor: '#ffaa00',
                        pointHoverBorderColor: '#041614',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            color: '#b3fff2',
                            boxWidth: 12,
                            boxHeight: 12,
                            font: {
                                family: "'Share Tech Mono', monospace",
                                size: 10
                            },
                            padding: 10
                        }
                    },
                    tooltip: {
                        titleFont: { family: "'Share Tech Mono', monospace" },
                        bodyFont: { family: "'Share Tech Mono', monospace" },
                        backgroundColor: 'rgba(4, 22, 20, 0.95)',
                        titleColor: '#00ffd5',
                        bodyColor: '#b3fff2',
                        borderColor: '#00806a',
                        borderWidth: 1,
                        padding: 10,
                        displayColors: false
                    }
                },
                scales: {
                    x: {
                        border: {
                            color: 'rgba(0, 255, 213, 0.2)',
                            width: 1.5
                        },
                        grid: {
                            color: 'rgba(0, 255, 213, 0.04)',
                            borderDash: [5, 5],
                            drawTicks: false
                        },
                        ticks: {
                            color: '#b3fff2',
                            padding: 8,
                            font: {
                                family: "'Share Tech Mono', monospace",
                                size: 10
                            }
                        }
                    },
                    y: {
                        border: {
                            color: 'rgba(0, 255, 213, 0.2)',
                            width: 1.5
                        },
                        grid: {
                            color: 'rgba(0, 255, 213, 0.04)',
                            borderDash: [5, 5],
                            drawTicks: false
                        },
                        ticks: {
                            color: '#b3fff2',
                            padding: 8,
                            font: {
                                family: "'Share Tech Mono', monospace",
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    }

    // -------------------------------------------------------------
    // Clearance Distribution Chart
    // -------------------------------------------------------------
    const savedPlayerName = localStorage.getItem('playerName') || 'HOST';
    const playersList = [
        { name: savedPlayerName.toUpperCase(), status: 'ACTIVE' },
        { name: 'NEO_MATRIX', status: 'ACTIVE' },
        { name: 'TRINITY_SYS', status: 'ACTIVE' },
        { name: 'DECKARD_REP', status: 'SUSPENDED' },
        { name: 'CYPHER_TRAITOR', status: 'BANNED' },
        { name: 'JOHNNY_MNEMONIC', status: 'ACTIVE' },
        { name: 'K_REPLICANT_9', status: 'SUSPENDED' },
        { name: 'SABOTAGE_VIRUS', status: 'BANNED' }
    ];

    let activeCount = 0;
    let bannedCount = 0;
    let suspendedCount = 0;

    playersList.forEach(player => {
        if (player.status === 'ACTIVE') activeCount++;
        else if (player.status === 'BANNED') bannedCount++;
        else if (player.status === 'SUSPENDED') suspendedCount++;
    });

    const statusCtx = document.getElementById('status-pie-chart');
    if (statusCtx && typeof Chart !== 'undefined') {
        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: ['ACTIVE USERS', 'BANNED USERS', 'SUSPENDED USERS'],
                datasets: [{
                    data: [activeCount, bannedCount, suspendedCount],
                    backgroundColor: [
                        'rgba(57, 255, 20, 0.65)',  // Neon Green
                        'rgba(255, 0, 85, 0.65)',   // Neon Red
                        'rgba(255, 170, 0, 0.65)'   // Neon Orange/Amber
                    ],
                    borderColor: [
                        '#39ff14',
                        '#ff0055',
                        '#ffaa00'
                    ],
                    borderWidth: 1.5,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            color: '#b3fff2',
                            font: {
                                family: "'Share Tech Mono', monospace",
                                size: 10
                            },
                            padding: 15
                        }
                    },
                    tooltip: {
                        titleFont: { family: "'Share Tech Mono', monospace" },
                        bodyFont: { family: "'Share Tech Mono', monospace" },
                        backgroundColor: 'rgba(4, 22, 20, 0.9)',
                        titleColor: '#00ffd5',
                        bodyColor: '#b3fff2',
                        borderColor: '#00806a',
                        borderWidth: 1
                    }
                }
            }
        });
    }
});
