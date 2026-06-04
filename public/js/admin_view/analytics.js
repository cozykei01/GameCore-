document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------
    // Monthly Revenue Trend (Line Chart - Straight style)
    // -------------------------------------------------------------
    const revenueCtx = document.getElementById('revenue-line-chart');
    if (revenueCtx && typeof Chart !== 'undefined') {
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00', '20:00'],
                datasets: [{
                    label: 'DAILY REVENUE ($)',
                    data: [420, 680, 1250, 940, 1100, 1600, 1420],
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
                }]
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
                            }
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

        // Time filter button functionality
        const filterButtons = document.querySelectorAll('.filter-btn');
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Toggle active class
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                // Play click sound
                if (typeof window.playSfx === 'function') {
                    window.playSfx('click');
                }

                const filter = btn.getAttribute('data-filter');

                if (filter === 'day') {
                    revenueChart.data.labels = ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00', '20:00'];
                    revenueChart.data.datasets[0].data = [420, 680, 1250, 940, 1100, 1600, 1420];
                    revenueChart.data.datasets[0].label = 'DAILY REVENUE ($)';
                } else if (filter === 'week') {
                    revenueChart.data.labels = ['WK 22', 'WK 23', 'WK 24', 'WK 25', 'WK 26', 'WK 27', 'WK 28'];
                    revenueChart.data.datasets[0].data = [3200, 4800, 4100, 5600, 6800, 7200, 8400];
                    revenueChart.data.datasets[0].label = 'WEEKLY REVENUE ($)';
                } else if (filter === 'month') {
                    revenueChart.data.labels = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL'];
                    revenueChart.data.datasets[0].data = [15400, 18200, 16900, 22100, 28400, 32100, 38500];
                    revenueChart.data.datasets[0].label = 'MONTHLY REVENUE ($)';
                } else if (filter === 'year') {
                    revenueChart.data.labels = ['2021', '2022', '2023', '2024', '2025', '2026'];
                    revenueChart.data.datasets[0].data = [142000, 185000, 210000, 245000, 290000, 325000];
                    revenueChart.data.datasets[0].label = 'YEARLY REVENUE ($)';
                }

                revenueChart.update();
            });
        });
    }

    // -------------------------------------------------------------
    // Genre Download Rate Percentage Chart (Doughnut Chart)
    // -------------------------------------------------------------
    const categoryCtx = document.getElementById('category-doughnut-chart');
    if (categoryCtx && typeof Chart !== 'undefined') {
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: [
                    'ACTION', 'ADVENTURE', 'RPG', 'STRATEGY', 
                    'SIMULATION', 'SPORTS & RACING', 'HORROR', 
                    'SURVIVAL', 'CASUAL/PARTY', 'PLATFORMER', 'OTOME'
                ],
                datasets: [{
                    data: [24, 12, 18, 10, 8, 6, 7, 5, 4, 3, 3],
                    backgroundColor: [
                        'rgba(0, 255, 213, 0.65)',  // Neon Cyan
                        'rgba(57, 255, 20, 0.65)',   // Neon Green
                        'rgba(255, 170, 0, 0.65)',   // Neon Amber
                        'rgba(255, 0, 85, 0.65)',    // Neon Red
                        'rgba(200, 0, 255, 0.65)',   // Neon Purple
                        'rgba(0, 150, 255, 0.65)',   // Neon Blue
                        'rgba(180, 0, 0, 0.65)',     // Dark Red
                        'rgba(0, 255, 100, 0.65)',   // Lime Green
                        'rgba(255, 255, 0, 0.65)',   // Yellow
                        'rgba(255, 100, 255, 0.65)', // Pink
                        'rgba(0, 255, 150, 0.65)'    // Mint Green
                    ],
                    borderColor: [
                        '#00ffd5',
                        '#39ff14',
                        '#ffaa00',
                        '#ff0055',
                        '#c800ff',
                        '#0096ff',
                        '#b40000',
                        '#00ff64',
                        '#ffff00',
                        '#ff64ff',
                        '#00ff96'
                    ],
                    borderWidth: 1.5,
                    hoverOffset: 8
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
                            boxWidth: 8,
                            font: {
                                family: "'Share Tech Mono', monospace",
                                size: 8.5
                            },
                            padding: 8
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
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed !== undefined) {
                                    label += context.parsed + '%';
                                }
                                return label;
                            }
                        }
                    }
                },
                cutout: '60%'
            }
        });
    }

    // -------------------------------------------------------------
    // Traffic Source origins (Bar Chart)
    // -------------------------------------------------------------
    const trafficCtx = document.getElementById('traffic-bar-chart');
    if (trafficCtx && typeof Chart !== 'undefined') {
        new Chart(trafficCtx, {
            type: 'bar',
            data: {
                labels: ['DIRECT', 'SEARCH ENG', 'REFERRAL', 'SOCIAL'],
                datasets: [{
                    label: 'SESSIONS',
                    data: [1420, 1180, 640, 480],
                    backgroundColor: 'rgba(0, 255, 213, 0.25)',
                    borderColor: '#00ffd5',
                    borderWidth: 1.5,
                    hoverBackgroundColor: 'rgba(0, 255, 213, 0.5)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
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
});
