@extends('layout.app')

@section('title', 'Expense Report')

@section('content')
    <style>
        .dataTables_info {
            float: left;
            padding-right: 15px;
            font-size: 12px;
            color: #5e5873;
            font-weight: 600;
        }

        tbody#purchase-data tr td:nth-child(2) {
            display: flex;
            align-items: center;
        }

        .table-scroll-top {
            display: none;
        }

        .table-scroll-top {
            overflow-x: auto;
            overflow-y: hidden;
            height: 20px;
            width: 100%;
            margin-bottom: 5px;
        }

        .table-scroll-top div {
            height: 1px;
        }

        #expenseChart {
            width: 100% !important;
            height: 100% !important;
            max-height: 320px;
            /* Keeps it nicely fixed inside the card */
        }

        .total_expense {
            font-weight: 600;
            color: #1b2850;
            border: 1px solid #1b2850;
        }

        @media screen and (max-width: 768px) {
            .table-scroll-top {
                display: block;
            }

            .table-top {
                flex-direction: row;
                margin-bottom: 0 !important;
            }

            .table-top .wordset {
                margin-top: 0 !important;
            }

            .dataTables_length {
                margin-left: .8rem !important;
                margin-bottom: 1rem !important;
            }

            .dataTables_filter {
                text-align: left !important;
            }
        }
    </style>
    @if (session('error'))
        <div class="alert alert-danger" id="error-message">
            {{ session('error') }}
        </div>

        <style>
            .fade-out {
                opacity: 1;
                transition: opacity 0.5s ease-out;
            }

            .fade-out.hidden {
                opacity: 0;
            }
        </style>

        <script>
            setTimeout(function() {
                let alert = document.getElementById('error-message');
                if (alert) {
                    alert.classList.add('hidden'); // Triggers the fade-out transition
                    // Remove the element from DOM after fadeout (optional)
                    setTimeout(function() {
                        alert.style.display = 'none';
                    }, 500); // match the CSS transition duration (0.5s)
                }
            }, 4000);
        </script>
    @endif
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Expense Report</h4>
                <!-- <h6>Manage your Expense Report</h6> -->
            </div>
            <div class="total-expense-summary">
                <h5 id="total-expense-amount" class="mb-0 px-3 py-1 mx-3 rounded bg-light total_expense">
                    <!-- Gets updated by JS -->Total:
                </h5>
            </div>
        </div>

        {{-- <div class="col-md-12">
            <div class="card">
                <div class="card-body" style="height: 500px;">
                    <h5 class="card-title mb-3">Expense Summary</h5>
                    <div style="position: relative; height: 100%; width: 100%;">
                        <canvas id="expenseChart"></canvas>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between flex-wrap">
                <h6 class="fw-bold mb-0 text-secondary d-flex align-items-center">
                    <i class="fa-solid fa-chart-column me-2 text-primary"></i>
                    Expense Summary
                </h6>

                <!-- 🔹 Summary inline with title -->
                <div id="expense-filter-summary"
                    style="
        display:none;
        background:#f9fafb;
        border:1px solid #e5e7eb;
        border-radius:6px;
        padding:6px 10px;
        font-size:14px;
        font-weight:500;
        color:#374151;
        align-items:center;
        justify-content:center;
        gap:6px;
        white-space:nowrap;
        transition:all 0.3s ease;
    ">
                </div>

            </div>

            <div class="card-body d-flex align-items-center justify-content-center" style="height: 350px;">
                <canvas id="expenseChart" style="max-height: 320px; width: 100%;"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-top">
                    <div class="search-set">
                        <select id="date-filter" class="form-select form-select-sm">
                            <option value="">All Time</option>
                            <option value="this_week">This Week</option>
                            <option value="this_month">This Month</option>
                            <option value="last_6_months">Last 6 Months</option>
                            <option value="this_year">This Year</option>
                            <option value="previous_year">Previous Year</option>
                        </select>
                        <select id="month-filter" class="form-select form-select-sm"
                            style="margin-right:8px; margin-left: 8px;">
                            <option value="">All Months</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                            @endfor
                        </select>

                        <select id="year-filter" class="form-select form-select-sm" style="margin-right:8px;">
                            <option value="">All Years</option>
                            @for ($y = date('Y'); $y >= date('Y') - 10; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>

                        <select id="expenseType-filter" class="form-select form-select-sm"
                            style="margin-right:8px; min-width: 180px;">
                            <option value="">All Expense Type</option>
                            @isset($expenseTypes)
                                @foreach ($expenseTypes as $expenseType)
                                    <option value="{{ $expenseType->id }}">{{ $expenseType->type }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                    <div class="wordset">
                        <ul>
                            <li>
                                <a id="generate-pdf" href="javascript:void(0);" data-bs-toggle="tooltip"
                                    data-bs-placement="top" title="Download PDF">
                                    <button class="btn btn-primary btn-sm">View PDF</button>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="table-scroll-top">
                    <div></div>
                </div>
                <div class="table-responsive">
                    <table class="table datanew">
                        <thead>
                            <tr>
                                <th>
                                    <label class="checkboxs">
                                        <input type="checkbox" id="select-all">
                                        <span class="checkmarks"></span>
                                    </label>
                                </th>
                                <th>Expense Name</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Expense For</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

            var table = $('.datanew').DataTable({
                destroy: true,
                paging: true,
                searching: true,
                ordering: true,
                responsive: true,
                language: {
                    emptyTable: "No expenses found.",
                    zeroRecords: "No expense record found.",
                    search: "Search:",
                    searchPlaceholder: ""
                }
            });

            // Initial load
            fetchExpenses();
            loadExpenseChart();

            // Handle filter changes
            $('#date-filter, #month-filter, #year-filter, #expenseType-filter').on('change', function() {
                const filter = $('#date-filter').val();
                const month = $('#month-filter').val();
                const year = $('#year-filter').val();
                const expenseTypeId = $('#expenseType-filter').val();

                fetchExpenses(filter, month, year, expenseTypeId);
                loadExpenseChart(filter, month, year, expenseTypeId);
            });

            /** ------------------------------------------
             * 📋 Fetch Expense Table Data + Total
             * ------------------------------------------ */
            function fetchExpenses(filter = '', month = '', year = '', expenseTypeId = '') {
                $.ajax({
                    url: '/api/expenses/report',
                    method: 'GET',
                    data: {
                        filter: filter,
                        month: month,
                        year: year,
                        expense_type_id: expenseTypeId,
                        selectedSubAdminId: selectedSubAdminId,
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    success: function(response) {
                        table.clear().draw();
                        let totalAmount = 0;

                        // ✅ Build rows & sum total
                        $.each(response.data, function(index, expense) {
                            totalAmount += parseFloat(expense.amount || 0);
                            table.row.add([
                                `<label class="checkboxs">
                        <input type="checkbox" class="expense-check" name="item_ids[]" value="${expense.id}">
                        <span class="checkmarks"></span>
                    </label>`,
                                `<a href="{{ route('expense.list') }}" style="text-decoration: none;">${expense.expense_name ?? 'N/A'}</a>`,
                                expense.formatted_amount,
                                formatDate(expense.expense_date),
                                `<div style="white-space: normal; word-break: break-word; max-width: 400px;">${expense.description ?? 'N/A'}</div>`,
                            ]).draw(false);
                        });

                        // ✅ Update total expense
                        const currencySymbol = response.currency_symbol || '₹';
                        const currencyPosition = response.currency_position || 'left';
                        const formattedTotal = totalAmount.toFixed(2);
                        const totalText = currencyPosition === 'left' ?
                            `${currencySymbol}${formattedTotal}` : `${formattedTotal}${currencySymbol}`;
                        $('#total-expense-amount').text(`Total: ${totalText}`);

                        // ✅ Show filter summary
                        showExpenseFilterSummary(filter, month, year, expenseTypeId);

                        // ✅ Fix top scroll sync
                        const topScroll = document.querySelector('.table-scroll-top');
                        const tableResponsive = document.querySelector('.table-responsive');
                        const tableElement = document.querySelector('.datanew');

                        if (topScroll && tableResponsive && tableElement) {
                            const topInnerDiv = topScroll.querySelector('div');
                            topInnerDiv.style.width = tableElement.scrollWidth + 'px';

                            topScroll.onscroll = () => {
                                tableResponsive.scrollLeft = topScroll.scrollLeft;
                            };
                            tableResponsive.onscroll = () => {
                                topScroll.scrollLeft = tableResponsive.scrollLeft;
                            };
                        }
                    },
                    error: function() {
                        alert('Failed to fetch expenses.');
                    }
                });
            }

            // 🟢 Global array to track selected expense IDs across all pages
            let allSelectedIds = [];

            /** -------------------------------------------------------
             * ✅ Handle "Select All" checkbox across all DataTable pages
             * ------------------------------------------------------- */
            $(document).on('change', '#select-all', function() {
                const isChecked = $(this).is(':checked');

                // ✅ Check or uncheck all checkboxes across all pages
                table.$('input[name="item_ids[]"]').prop('checked', isChecked);

                if (isChecked) {
                    // Add all expense IDs from all pages
                    allSelectedIds = table.$('input[name="item_ids[]"]').map(function() {
                        return $(this).val();
                    }).get();
                } else {
                    // Clear all selections
                    allSelectedIds = [];
                }

                console.log("✅ All Selected IDs (All Pages):", allSelectedIds);
            });

            /** -------------------------------------------------------
             * 🟢 Handle individual checkbox selection (per row)
             * ------------------------------------------------------- */
            $(document).on('change', 'input[name="item_ids[]"]', function() {
                const id = $(this).val();

                if ($(this).is(':checked')) {
                    if (!allSelectedIds.includes(id)) allSelectedIds.push(id);
                } else {
                    allSelectedIds = allSelectedIds.filter(x => x !== id);
                }

                // ✅ Update Select-All checkbox state based on all pages
                const totalCheckboxes = table.$('input[name="item_ids[]"]').length;
                const checkedCheckboxes = table.$('input[name="item_ids[]"]:checked').length;
                $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);

                console.log("🟢 Currently Selected IDs (All Pages):", allSelectedIds);
            });


            function showExpenseFilterSummary(filter, month, year, expenseTypeId) {
                let message = "All Expenses";

                if (filter) {
                    const filterLabels = {
                        'this_week': 'This Week',
                        'this_month': 'This Month',
                        'last_6_months': 'Last 6 Months',
                        'this_year': 'This Year',
                        'previous_year': 'Previous Year'
                    };
                    message = `Expenses - ${filterLabels[filter] || 'Custom'}`;
                }

                // ✅ Handle month/year logic cleanly
                if (month && year) {
                    const monthName = new Date(year, month - 1).toLocaleString('default', {
                        month: 'long'
                    });
                    message = `Expenses for ${monthName} ${year}`;
                } else if (month && !year) {
                    const monthName = new Date(2025, month - 1).toLocaleString('default', {
                        month: 'long'
                    }); // fallback year
                    message = `Expenses for ${monthName}`;
                } else if (year && !month) {
                    message = `Expenses for ${year}`;
                }

                if (expenseTypeId) {
                    const selectedText = $('#expenseType-filter option:selected').text();
                    message += ` — ${selectedText}`;
                }

                const $summary = $('#expense-filter-summary');
                $summary
                    .css('display', 'flex') // ✅ ensures flexbox layout
                    .hide()
                    .text(message)
                    .fadeIn(200);
            }

            function formatDate(dateStr) {
                const date = new Date(dateStr);
                const options = {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                };
                return date.toLocaleDateString('en-GB', options);
            }

            /** --------------------------------------
             * 📊 Expense Chart Function
             * -------------------------------------- */
            let expenseChart;

            function loadExpenseChart(filter = '', month = '', year = '', expenseTypeId = '') {
                $.ajax({
                    url: '/api/expenses/report',
                    method: 'GET',
                    data: {
                        filter,
                        month,
                        year,
                        expense_type_id: expenseTypeId,
                        selectedSubAdminId,
                    },
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        const chartContainer = $("#expenseChart").parent();
                        $("#noExpenseMessage").remove();

                        // Destroy previous chart if exists
                        if (expenseChart) {
                            expenseChart.destroy();
                            expenseChart = null;
                        }

                        if (!response.data || response.data.length === 0) {
                            // ✅ Show no-data message
                            chartContainer.append(`
                                <div id="noExpenseMessage"
                                    style="
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        height: 100%;
                                        width: 100%;
                                        color: #6b7280;
                                        font-size: 16px;
                                        text-align: center;
                                        margin-left: -1212px
                                    ">
                                    No expense data found.
                                </div>
                            `);
                            return;
                        }

                        // ✅ Aggregate expenses by name
                        const totals = {};
                        response.data.forEach(item => {
                            const name = item.expense_name || 'Unknown';
                            const amount = parseFloat(item.amount) || 0;
                            totals[name] = (totals[name] || 0) + amount;
                        });

                        // ✅ Sort and take top 10
                        const sorted = Object.entries(totals)
                            .sort((a, b) => b[1] - a[1])
                            .slice(0, 15);

                        const labels = sorted.map(item => item[0]);
                        const values = sorted.map(item => item[1]);

                        const ctx = document.getElementById('expenseChart').getContext('2d');
                        expenseChart = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels,
                                datasets: [{
                                    label: 'Total Expense (₹)',
                                    data: values,
                                    backgroundColor: [
                                        '#4e73df', '#1cc88a', '#36b9cc',
                                        '#f6c23e', '#e74a3b', '#858796',
                                        '#5a5c69', '#20c997', '#6610f2', '#fd7e14'
                                    ],
                                    borderWidth: 1,
                                    borderRadius: 4,
                                    barThickness: 20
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
                                        callbacks: {
                                            label: context => `₹${context.formattedValue}`
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        ticks: {
                                            autoSkip: false,
                                            callback: function(value) {
                                                const label = this.getLabelForValue(value);
                                                return label.length > 15 ? label.substring(
                                                    0, 15) + "..." : label;
                                            }
                                        },
                                        grid: {
                                            display: false
                                        }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            color: "#e5e7eb"
                                        }
                                    }
                                }
                            }
                        });
                    },
                    error: function(xhr) {
                        console.error("Expense chart load failed", xhr);
                    }
                });
            }
            // document.getElementById('generate-pdf').addEventListener('click', function() {
            //     let selectedIds = [];
            //     document.querySelectorAll('input[name="item_ids[]"]:checked').forEach(function(checkbox) {
            //         console.log("Checked ID:", checkbox.value); // ✅ Check this

            //         selectedIds.push(checkbox.value);
            //         console.log("Selected IDs:", selectedIds);

            //     });

            //     if (selectedIds.length === 0) {
            //         Swal.fire({
            //             icon: 'warning',
            //             title: 'No Selection',
            //             text: 'Please select at least one expense to generate the PDF.',
            //             confirmButtonColor: '#2f198a',
            //             confirmButtonText: 'OK'
            //         });
            //         return;
            //     }

            //     // Construct the URL using slashes
            //     const url = `/expense/report/${selectedIds.join(',')}`;
            //     window.open(url, '_blank');
            // });
            document.getElementById('generate-pdf').addEventListener('click', function() {
                if (allSelectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Selection',
                        text: 'Please select at least one expense to generate the PDF.',
                        confirmButtonColor: '#2f198a',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                const url = `/expense/report/${allSelectedIds.join(',')}`;
                window.open(url, '_blank');
            });

        });
    </script>
@endpush
