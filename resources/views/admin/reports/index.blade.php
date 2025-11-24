@extends('layouts.admin')

@section('title', 'Reports & Analytics')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Reports & Analytics</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">View and export comprehensive reports</p>
        </div>
        <button onclick="exportAllCharts()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Export All Charts
        </button>
    </div>

    <!-- Appointments Report -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Appointments Overview</h2>
            <div class="flex gap-2">
                <select id="appointmentPeriod" class="border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white">
                    <option value="month">Last 6 Months</option>
                    <option value="week">Last 12 Weeks</option>
                    <option value="day">Last 30 Days</option>
                    <option value="year">Last Year</option>
                </select>
                <button onclick="exportChart('appointmentsChart')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Export
                </button>
            </div>
        </div>
        <div class="h-96">
            <canvas id="appointmentsChart"></canvas>
        </div>
    </div>

    <!-- Patients Statistics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Patients by Gender</h2>
                <button onclick="exportChart('genderChart')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                    Export
                </button>
            </div>
            <div class="h-96">
                <canvas id="genderChart"></canvas>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Patients by Age Group</h2>
                <button onclick="exportChart('ageGroupChart')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                    Export
                </button>
            </div>
            <div class="h-96">
                <canvas id="ageGroupChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Vaccinations Report -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Vaccinations Overview</h2>
            <button onclick="exportChart('vaccinationsChart')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                Export
            </button>
        </div>
        <div class="h-96">
            <canvas id="vaccinationsChart"></canvas>
        </div>
    </div>

    <!-- Inventory Report -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Inventory by Category</h2>
                <button onclick="exportChart('inventoryChart')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                    Export
                </button>
            </div>
            <div class="h-96">
                <canvas id="inventoryChart"></canvas>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Low Stock Items</h2>
                <button onclick="exportLowStockTable()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                    Export
                </button>
            </div>
            <div class="overflow-y-auto h-96">
                <table class="w-full" id="lowStockTable">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left text-gray-900 dark:text-white">Item</th>
                            <th class="px-4 py-2 text-left text-gray-900 dark:text-white">Current</th>
                            <th class="px-4 py-2 text-left text-gray-900 dark:text-white">Threshold</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Visits Report -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Visits Over Time</h2>
            <button onclick="exportChart('visitsChart')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                Export
            </button>
        </div>
        <div class="h-96">
            <canvas id="visitsChart"></canvas>
        </div>
    </div>

    <!-- Most Common Complaints -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Most Common Complaints</h2>
            <div class="flex gap-2">
                <select id="complaintsPeriod" class="border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white">
                    <option value="month">Last Month</option>
                    <option value="3months">Last 3 Months</option>
                    <option value="6months">Last 6 Months</option>
                    <option value="year">Last Year</option>
                </select>
                <button onclick="exportChart('complaintsChart')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Export
                </button>
            </div>
        </div>
        <div class="h-96">
            <canvas id="complaintsChart"></canvas>
        </div>
    </div>

    <!-- Most Common Diagnoses -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Most Common Diagnoses</h2>
            <div class="flex gap-2">
                <select id="diagnosesPeriod" class="border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white">
                    <option value="month">Last Month</option>
                    <option value="3months">Last 3 Months</option>
                    <option value="6months">Last 6 Months</option>
                    <option value="year">Last Year</option>
                </select>
                <button onclick="exportChart('diagnosesChart')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Export
                </button>
            </div>
        </div>
        <div class="h-96">
            <canvas id="diagnosesChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
let charts = {};

// Get theme-aware colors
function getThemeColors() {
    const isDark = document.documentElement.classList.contains('dark');
    return {
        text: isDark ? '#f3f4f6' : '#1f2937',
        grid: isDark ? 'rgba(75, 85, 99, 0.3)' : 'rgba(0, 0, 0, 0.1)',
        dataLabel: isDark ? '#ffffff' : '#1f2937'
    };
}

// Chart.js default color configuration
Chart.defaults.color = getThemeColors().text;
Chart.defaults.borderColor = getThemeColors().grid;

// Initialize all charts
document.addEventListener('DOMContentLoaded', function() {
    loadAppointmentsData();
    loadPatientsData();
    loadVaccinationsData();
    loadInventoryData();
    loadVisitsData();
    loadComplaintsData();
    loadDiagnosesData();

    // Listen for period change
    document.getElementById('appointmentPeriod').addEventListener('change', loadAppointmentsData);
    document.getElementById('complaintsPeriod').addEventListener('change', loadComplaintsData);
    document.getElementById('diagnosesPeriod').addEventListener('change', loadDiagnosesData);
});

async function loadAppointmentsData() {
    try {
        const period = document.getElementById('appointmentPeriod').value;
        const response = await fetch(`/admin/reports/appointments-data?period=${period}`);
        const data = await response.json();

    const ctx = document.getElementById('appointmentsChart').getContext('2d');
    
    if (charts.appointments) {
        charts.appointments.destroy();
    }

    charts.appointments = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [...new Set(data.map(d => d.date))],
            datasets: [{
                label: 'Confirmed',
                data: data.filter(d => d.status === 'confirmed').map(d => ({x: d.date, y: d.count})),
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
            }, {
                label: 'Pending',
                data: data.filter(d => d.status === 'pending').map(d => ({x: d.date, y: d.count})),
                borderColor: 'rgb(234, 179, 8)',
                backgroundColor: 'rgba(234, 179, 8, 0.1)',
            }, {
                label: 'Cancelled',
                data: data.filter(d => d.status === 'cancelled').map(d => ({x: d.date, y: d.count})),
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        },
                        usePointStyle: true
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += context.parsed.y + ' appointments';
                            return label;
                        }
                    }
                },
                datalabels: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: getThemeColors().text
                    },
                    title: {
                        display: true,
                        text: 'Number of Appointments',
                        color: getThemeColors().text
                    },
                    grid: {
                        color: getThemeColors().grid
                    }
                },
                x: {
                    ticks: {
                        color: getThemeColors().text
                    },
                    title: {
                        display: true,
                        text: 'Date',
                        color: getThemeColors().text
                    },
                    grid: {
                        color: getThemeColors().grid
                    }
                }
            }
        }
    });
    } catch (error) {
        console.error('Error loading appointments data:', error);
    }
}

async function loadPatientsData() {
    try {
        const response = await fetch('/admin/reports/patients-data');
        const data = await response.json();

    // Gender Chart
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    
    if (charts.gender) {
        charts.gender.destroy();
    }
    
    // Create unique gender labels and data
    const genderMap = {};
    data.by_gender.forEach(d => {
        const genderLower = d.gender.toLowerCase();
        let label = 'Other';
        if (genderLower === 'male' || genderLower === 'm') {
            label = 'Male';
        } else if (genderLower === 'female' || genderLower === 'f') {
            label = 'Female';
        } else if (genderLower === 'other') {
            label = 'Other';
        }
        genderMap[label] = (genderMap[label] || 0) + parseInt(d.count);
    });
    
    const genderLabels = Object.keys(genderMap);
    const genderData = Object.values(genderMap);
    const genderColors = {
        'Male': 'rgb(59, 130, 246)',
        'Female': 'rgb(236, 72, 153)',
        'Other': 'rgb(168, 85, 247)'
    };
    
    const totalPatients = genderData.reduce((a, b) => a + b, 0);
    
    charts.gender = new Chart(genderCtx, {
        type: 'doughnut',
        data: {
            labels: genderLabels,
            datasets: [{
                data: genderData,
                backgroundColor: genderLabels.map(label => genderColors[label]),
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        },
                        generateLabels: function(chart) {
                            const data = chart.data;
                            if (data.labels.length && data.datasets.length) {
                                return data.labels.map((label, i) => {
                                    const value = data.datasets[0].data[i];
                                    const percentage = ((value / totalPatients) * 100).toFixed(1);
                                    return {
                                        text: `${label}: ${value} (${percentage}%)`,
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        hidden: false,
                                        index: i
                                    };
                                });
                            }
                            return [];
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const percentage = ((value / totalPatients) * 100).toFixed(1);
                            return `${label}: ${value} patients (${percentage}%)`;
                        }
                    }
                },
                datalabels: {
                    color: '#fff',
                    font: {
                        size: 14,
                        weight: 'bold'
                    },
                    formatter: (value, context) => {
                        const percentage = ((value / totalPatients) * 100).toFixed(1);
                        return `${percentage}%\n(${value})`;
                    }
                }
            }
        }
    });

    // Age Group Chart
    const ageCtx = document.getElementById('ageGroupChart').getContext('2d');
    
    if (charts.ageGroup) {
        charts.ageGroup.destroy();
    }
    
    charts.ageGroup = new Chart(ageCtx, {
        type: 'bar',
        data: {
            labels: data.by_age_group.map(d => d.age_group),
            datasets: [{
                label: 'Number of Patients',
                data: data.by_age_group.map(d => d.count),
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(249, 115, 22, 0.8)',
                    'rgba(168, 85, 247, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                    'rgba(234, 179, 8, 0.8)'
                ],
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.x + ' patients';
                        }
                    }
                },
                datalabels: {
                    anchor: 'end',
                    align: 'right',
                    color: function(context) {
                        return document.documentElement.classList.contains('dark') ? '#ffffff' : '#1f2937';
                    },
                    font: {
                        size: 12,
                        weight: 'bold'
                    },
                    formatter: (value) => value
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: getThemeColors().text
                    },
                    title: {
                        display: true,
                        text: 'Number of Patients',
                        color: getThemeColors().text
                    },
                    grid: {
                        color: getThemeColors().grid
                    }
                },
                x: {
                    ticks: {
                        color: getThemeColors().text
                    },
                    title: {
                        display: true,
                        text: 'Age Group',
                        color: getThemeColors().text
                    },
                    grid: {
                        color: getThemeColors().grid
                    }
                }
            }
        }
    });
    } catch (error) {
        console.error('Error loading patients data:', error);
    }
}

async function loadVaccinationsData() {
    try {
        const response = await fetch('/admin/reports/vaccinations-data');
        const data = await response.json();

    const ctx = document.getElementById('vaccinationsChart').getContext('2d');
    
    if (charts.vaccinations) {
        charts.vaccinations.destroy();
    }
    
    charts.vaccinations = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.by_vaccine.map(d => d.vaccine_name),
            datasets: [{
                label: 'Vaccinations Administered',
                data: data.by_vaccine.map(d => d.count),
                backgroundColor: 'rgb(34, 197, 94)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.x + ' doses';
                        }
                    }
                },
                datalabels: {
                    anchor: 'end',
                    align: 'right',
                    color: function(context) {
                        return document.documentElement.classList.contains('dark') ? '#ffffff' : '#1f2937';
                    },
                    font: {
                        size: 12,
                        weight: 'bold'
                    },
                    formatter: (value) => value
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: getThemeColors().text
                    },
                    title: {
                        display: true,
                        text: 'Number of Doses',
                        color: getThemeColors().text
                    },
                    grid: {
                        color: getThemeColors().grid
                    }
                },
                y: {
                    ticks: {
                        color: getThemeColors().text
                    },
                    title: {
                        display: true,
                        text: 'Vaccine Type',
                        color: getThemeColors().text
                    },
                    grid: {
                        color: getThemeColors().grid
                    }
                }
            }
        }
    });
    } catch (error) {
        console.error('Error loading vaccinations data:', error);
    }
}

async function loadInventoryData() {
    try {
        const response = await fetch('/admin/reports/inventory-data');
        const data = await response.json();

    const ctx = document.getElementById('inventoryChart').getContext('2d');
    
    if (charts.inventory) {
        charts.inventory.destroy();
    }
    
    const inventoryData = data.by_category.map(d => d.count);
    const totalInventory = inventoryData.reduce((a, b) => a + b, 0);
    
    charts.inventory = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: data.by_category.map(d => d.category || 'Uncategorized'),
            datasets: [{
                data: inventoryData,
                backgroundColor: [
                    'rgb(59, 130, 246)',
                    'rgb(34, 197, 94)',
                    'rgb(234, 179, 8)',
                    'rgb(239, 68, 68)',
                    'rgb(168, 85, 247)',
                    'rgb(236, 72, 153)',
                    'rgb(99, 102, 241)',
                ],
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        },
                        generateLabels: function(chart) {
                            const data = chart.data;
                            if (data.labels.length && data.datasets.length) {
                                return data.labels.map((label, i) => {
                                    const value = data.datasets[0].data[i];
                                    const percentage = ((value / totalInventory) * 100).toFixed(1);
                                    return {
                                        text: `${label}: ${value} items (${percentage}%)`,
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        hidden: false,
                                        index: i
                                    };
                                });
                            }
                            return [];
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const percentage = ((value / totalInventory) * 100).toFixed(1);
                            return `${label}: ${value} items (${percentage}%)`;
                        }
                    }
                },
                datalabels: {
                    color: '#fff',
                    font: {
                        size: 14,
                        weight: 'bold'
                    },
                    formatter: (value, context) => {
                        const percentage = ((value / totalInventory) * 100).toFixed(1);
                        return `${percentage}%\n(${value})`;
                    }
                }
            }
        }
    });

    // Update low stock table
    const tbody = document.querySelector('#lowStockTable tbody');
    tbody.innerHTML = data.low_stock_items.map(item => `
        <tr>
            <td class="px-4 py-2 text-gray-900 dark:text-white">${item.name}</td>
            <td class="px-4 py-2 text-gray-900 dark:text-white">${item.quantity_in_stock} ${item.unit || ''}</td>
            <td class="px-4 py-2 text-gray-900 dark:text-white">${item.minimum_stock_level} ${item.unit || ''}</td>
        </tr>
    `).join('');
    } catch (error) {
        console.error('Error loading inventory data:', error);
    }
}

async function loadVisitsData() {
    try {
        const response = await fetch('/admin/reports/visits-data');
        const data = await response.json();

        const ctx = document.getElementById('visitsChart').getContext('2d');
        
        if (charts.visits) {
            charts.visits.destroy();
        }
        
        // Check if there's no data
        if (!data.over_time || data.over_time.length === 0) {
            charts.visits = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: []
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: 'No visit data available for the last 6 months',
                            font: { size: 14 },
                            color: getThemeColors().text
                        }
                    }
                }
            });
            return;
        }
        
        charts.visits = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.over_time.map(d => d.date),
                datasets: [{
                    label: 'Number of Visits',
                    data: data.over_time.map(d => d.count),
                    borderColor: 'rgb(168, 85, 247)',
                    backgroundColor: 'rgba(168, 85, 247, 0.1)',
                    fill: true,
                    tension: 0.4,
                }]
            },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        font: {
                            size: 12
                        },
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' visits';
                        }
                    }
                },
                datalabels: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: getThemeColors().text
                    },
                    title: {
                        display: true,
                        text: 'Number of Visits',
                        color: getThemeColors().text
                    },
                    grid: {
                        color: getThemeColors().grid
                    }
                },
                x: {
                    ticks: {
                        color: getThemeColors().text
                    },
                    title: {
                        display: true,
                        text: 'Date',
                        color: getThemeColors().text
                    },
                    grid: {
                        color: getThemeColors().grid
                    }
                }
            }
        }
    });
    } catch (error) {
        console.error('Error loading visits data:', error);
    }
}

async function loadComplaintsData() {
    try {
        const period = document.getElementById('complaintsPeriod').value;
        const response = await fetch(`/admin/reports/common-complaints?period=${period}`);
        const data = await response.json();

        const ctx = document.getElementById('complaintsChart').getContext('2d');
        
        if (charts.complaints) {
            charts.complaints.destroy();
        }
        
        // Check if there's no data
        if (!data || data.length === 0) {
            charts.complaints = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: []
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: 'No complaint data available for this period',
                            font: { size: 14 },
                            color: getThemeColors().text
                        }
                    }
                }
            });
            return;
        }
        
        charts.complaints = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(d => d.complaint),
                datasets: [{
                    label: 'Number of Cases',
                    data: data.map(d => d.count),
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgb(59, 130, 246)',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Cases: ' + context.parsed.x;
                            }
                        }
                    },
                    datalabels: {
                        anchor: 'end',
                        align: 'right',
                        color: getThemeColors().dataLabel,
                        font: {
                            weight: 'bold'
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: getThemeColors().text
                        },
                        title: {
                            display: true,
                            text: 'Number of Cases',
                            color: getThemeColors().text
                        },
                        grid: {
                            color: getThemeColors().grid
                        }
                    },
                    y: {
                        ticks: {
                            color: getThemeColors().text
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error loading complaints data:', error);
    }
}

async function loadDiagnosesData() {
    try {
        const period = document.getElementById('diagnosesPeriod').value;
        const response = await fetch(`/admin/reports/common-diagnoses?period=${period}`);
        const data = await response.json();

        const ctx = document.getElementById('diagnosesChart').getContext('2d');
        
        if (charts.diagnoses) {
            charts.diagnoses.destroy();
        }
        
        // Check if there's no data
        if (!data || data.length === 0) {
            charts.diagnoses = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: []
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        title: {
                            display: true,
                            text: 'No diagnosis data available for this period',
                            font: { size: 14 },
                            color: getThemeColors().text
                        }
                    }
                }
            });
            return;
        }
        
        charts.diagnoses = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.map(d => d.diagnosis),
                datasets: [{
                    label: 'Number of Cases',
                    data: data.map(d => d.count),
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Cases: ' + context.parsed.x;
                            }
                        }
                    },
                    datalabels: {
                        anchor: 'end',
                        align: 'right',
                        color: getThemeColors().dataLabel,
                        font: {
                            weight: 'bold'
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: getThemeColors().text
                        },
                        title: {
                            display: true,
                            text: 'Number of Cases',
                            color: getThemeColors().text
                        },
                        grid: {
                            color: getThemeColors().grid
                        }
                    },
                    y: {
                        ticks: {
                            color: getThemeColors().text
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error loading diagnoses data:', error);
    }
}

function exportChart(chartId) {
    // Export single chart as PDF
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('l', 'mm', 'a4'); // Landscape for better chart display
    
    const canvas = document.getElementById(chartId);
    const imgData = canvas.toDataURL('image/png');
    
    const pageWidth = pdf.internal.pageSize.getWidth();
    const pageHeight = pdf.internal.pageSize.getHeight();
    const margin = 20;
    
    // Add title
    const chartTitles = {
        'appointmentsChart': 'Appointments Overview',
        'genderChart': 'Patients by Gender',
        'ageGroupChart': 'Patients by Age Group',
        'vaccinationsChart': 'Vaccinations Overview',
        'inventoryChart': 'Inventory by Category',
        'visitsChart': 'Visits Over Time'
    };
    
    pdf.setFontSize(16);
    pdf.text(chartTitles[chartId] || 'Chart', margin, margin);
    
    pdf.setFontSize(10);
    pdf.setTextColor(100, 100, 100);
    pdf.text(`Generated on ${new Date().toLocaleDateString()}`, margin, margin + 7);
    
    // Add chart image
    const imgWidth = pageWidth - (2 * margin);
    const imgHeight = pageHeight - (2 * margin) - 15;
    pdf.addImage(imgData, 'PNG', margin, margin + 15, imgWidth, imgHeight);
    
    // Save the PDF
    pdf.save(`${chartId}-${new Date().toISOString().split('T')[0]}.pdf`);
}

async function exportAllCharts() {
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('l', 'mm', 'a4'); // Landscape orientation
    
    const chartConfigs = [
        { id: 'appointmentsChart', title: 'Appointments Overview' },
        { id: 'genderChart', title: 'Patients by Gender' },
        { id: 'ageGroupChart', title: 'Patients by Age Group' },
        { id: 'vaccinationsChart', title: 'Vaccinations Overview' },
        { id: 'inventoryChart', title: 'Inventory by Category' },
        { id: 'visitsChart', title: 'Visits Over Time' }
    ];
    
    const pageWidth = pdf.internal.pageSize.getWidth();
    const pageHeight = pdf.internal.pageSize.getHeight();
    const margin = 15;
    const headerHeight = 25;
    const titleHeight = 10;
    const chartWidth = pageWidth - (2 * margin);
    const chartHeight = pageHeight - (2 * margin) - headerHeight - titleHeight; // Full page per chart
    
    for (let i = 0; i < chartConfigs.length; i++) {
        const config = chartConfigs[i];
        const canvas = document.getElementById(config.id);
        
        if (!canvas) continue;
        
        // Add new page for each chart (except first)
        if (i > 0) {
            pdf.addPage();
        }
        
        // Add header on first page only
        if (i === 0) {
            pdf.setFontSize(18);
            pdf.setTextColor(0, 0, 0);
            pdf.text('Reports & Analytics', margin, margin);
            pdf.setFontSize(10);
            pdf.setTextColor(100, 100, 100);
            pdf.text(`Generated on ${new Date().toLocaleDateString()}`, margin, margin + 5);
        }
        
        // Add chart title
        const titleY = i === 0 ? margin + headerHeight : margin;
        pdf.setFontSize(14);
        pdf.setTextColor(0, 0, 0);
        pdf.text(config.title, margin, titleY);
        
        // Add chart image with full canvas content
        const imgData = canvas.toDataURL('image/png', 1.0);
        pdf.addImage(imgData, 'PNG', margin, titleY + 5, chartWidth, chartHeight);
    }
    
    // Save the PDF
    const fileName = `reports-analytics-${new Date().toISOString().split('T')[0]}.pdf`;
    pdf.save(fileName);
    
    // Show success message using modal
    showSuccessModal('Export Successful', `All charts exported successfully to ${fileName}`);
}

function exportLowStockTable() {
    const table = document.getElementById('lowStockTable');
    const rows = table.querySelectorAll('tbody tr');
    
    if (rows.length === 0) {
        alert('No low stock items to export');
        return;
    }
    
    // Create CSV content
    let csv = 'Item,Current Stock,Minimum Threshold\n';
    
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        const item = cells[0].textContent.trim();
        const current = cells[1].textContent.trim();
        const threshold = cells[2].textContent.trim();
        csv += `"${item}","${current}","${threshold}"\n`;
    });
    
    // Create download link
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `low-stock-items-${new Date().toISOString().split('T')[0]}.csv`;
    link.click();
    window.URL.revokeObjectURL(url);
}
</script>
@endsection
