<!-- resources/views/components/sidebar.blade.php -->
<aside
       class="fixed top-0 left-0 w-72 h-screen bg-gray-900 text-white shadow-lg z-50 
       transition-all duration-300 ease-in-out flex flex-col overflow-y-auto"
>
    
    <!-- Logo Section -->
    <div class="p-4 flex items-center justify-center">
        <img src="{{ asset('images/logo.webp') }}"
             alt="VETSTOCK - MANAGER"
             class="h-36 w-36 ml-2">
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 space-y-2 text-sm">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
            <i class="fas fa-tachometer-alt"></i>
            <span class="ml-3">Dashboard</span>
        </a>

        <!-- Supplier Management -->
         @role ('Super Admin|Admin|Staff')
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-truck"></i>
                <span  class="ml-3">Supplier Management</span>
            </summary>
            <div class="ml-6 mt-2 space-y-1 text-l">
                <a href="{{ route('suppliers.create') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-user-plus mr-2"></i><span> Add Supplier</span>
                </a>
                <a href="{{ route('suppliers.index') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-address-book mr-2"></i><span>Supplier List</span>
                </a>
                <a href="{{ route('suppliers.purchase-orders.create') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-file-invoice mr-2"></i><span>Add Purchase Order</span>
                </a>
                <a href="{{ route('suppliers.purchase-orders.index') }}" 
                    class="flex items-center hover:text-green-400">
                        <i class="fas fa-archive mr-2"></i>
                        <span>Purchase History</span>
                    </a>
                <a href="{{ route('suppliers.payments') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-money-check-alt mr-2"></i><span> Supplier Payments</span>
                </a>
            </div>
        </details>
        @endrole

        <!-- Inventory -->
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-pills"></i>
                <span class="ml-3">Inventory</span>
            </summary>
            <div class="ml-6 mt-2 space-y-1 text-l">
                <a href="{{ route('inventory.create') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-plus mr-2"></i><span> Add New Drug</span>
                </a>
                <a href="{{ route('inventory.index') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-list mr-2"></i><span> Drug List</span>
                </a>
                <a href="{{ route('inventory.stock-lots.index') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-boxes mr-2"></i><span> Stock Lots</span>
                </a>
                <a href="{{ route('inventory.adjustPage') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-sliders-h mr-2"></i><span> Stock Adjustment</span>
                </a>
                <a href="{{ route('inventory.categories') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-tags mr-2"></i><span> Categories</span>
                </a>
            </div>
        </details>

        <!-- Expiry Management -->
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-exclamation-triangle"></i>
                <span class="ml-3">Expiry Management</span>
            </summary>
            <div class="ml-6 mt-2 space-y-1 text-l">
                <a href="{{ route('expiry.nearing') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-hourglass-half mr-2"></i><span> Nearing Expiry Drugs</span>
                </a>
                <a href="{{ route('expiry.expired') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-ban mr-2"></i><span> Expired Drugs</span>
                </a>
                <a href="{{ route('expiry.notifications') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-bell mr-2"></i><span> Expiry Notifications</span>
                </a>
                @role ('Super Admin|Admin')
                <a href="{{ route('expiry.threshold') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-cogs mr-2"></i><span> Set Expiry Threshold</span>
                </a>
                @endrole
            </div>
        </details>

        <!-- Sales -->
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-cash-register"></i>
                <span class="ml-3"> Sales</span>
            </summary>
            <div class="ml-6 mt-2 space-y-1 text-l">
                <a href="{{ route('sales.create') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-plus-circle mr-2"></i><span> New Sale</span>
                </a>
                <a href="{{ route('sales.history') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-history mr-2"></i><span> Sales History</span>
                </a>
                <a href="{{ route('credits.index') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-credit-card mr-2"></i><span> Credits</span>
                </a>
                <a href="{{ route('receipts.create') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-receipt mr-2"></i><span> Receipt Printing</span>
                </a>
            </div>
        </details>
        
        <!-- Expenditure -->
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-wallet"></i>
                <span class="ml-3">Expenditure</span>
            </summary>
            <div class="ml-6 mt-2 space-y-1 text-l">
                <a href="{{ route('expenditures.create') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-plus-circle mr-2"></i><span>Add Expense</span>
                </a>
                <a href="{{ route('expense-categories.index') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-list-alt mr-2"></i><span>Categories</span>
                </a>
                <a href="{{ route('expenditures.history') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-history mr-2"></i><span>Expense History</span>
                </a>
            </div>
        </details>
        
        <!-- Human Resource -->
        @role ('Super Admin|Admin')
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-users"></i>
                <span class="ml-3">Human Resource</span>
            </summary>
        
            <div class="ml-6 mt-2 space-y-3 text-l">
                
                <!-- Employees -->
                <details>
                    <summary class="flex items-center px-2 py-1 rounded hover:text-green-400 cursor-pointer">
                        <i class="fas fa-user-tie mr-2"></i><span>Employees</span>
                    </summary>
                    <div class="ml-6 mt-2 space-y-1">
                        <a href="{{ route('employees.create') }}" class="flex items-center hover:text-green-400">
                            <i class="fas fa-plus-circle mr-2"></i><span>Add Employee</span>
                        </a>
                        <a href="{{ route('employees.index') }}" class="flex items-center hover:text-green-400">
                            <i class="fas fa-list-alt mr-2"></i><span>Employees List</span>
                        </a>
                    </div>
                </details>
        
                <!-- Payroll -->
                <details>
                    <summary class="flex items-center px-2 py-1 rounded hover:text-green-400 cursor-pointer">
                        <i class="fas fa-money-check-alt mr-2"></i><span>Payroll</span>
                    </summary>
                    <div class="ml-6 mt-2 space-y-1">
                        <a href="{{ route('salary-structures.create') }}" class="flex items-center hover:text-green-400">
                            <i class="fas fa-cogs mr-2"></i><span>Set Salary Structure</span>
                        </a>
                        <a href="{{ route('payrolls.create') }}" class="flex items-center hover:text-green-400">
                            <i class="fas fa-plus-circle mr-2"></i><span>Add Payroll</span>
                        </a>
                        <a href="{{ route('payrolls.history') }}" class="flex items-center hover:text-green-400">
                            <i class="fas fa-history mr-2"></i><span>Payroll History</span>
                        </a>
                    </div>
                </details>
        
            </div>
        </details>
         @endrole

        <!-- Reports -->
         @role ('Super Admin|Admin')
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-chart-line"></i>
                <span class="ml-3">Reports</span>
            </summary>
            <div class="ml-6 mt-2 space-y-1 text-l">
                <a href="{{ route('reports.sales') }}" 
                   class="flex items-center hover:text-green-400 {{ request()->routeIs('reports.sales') ? 'text-green-600 font-semibold' : '' }}">
                    <i class="fas fa-chart-bar mr-2"></i>
                    <span>Sales Reports</span>
                </a>
                <a href="{{ route('reports.credits') }}" 
                   class="flex items-center hover:text-green-400 {{ request()->routeIs('reports.credits') ? 'text-green-600 font-semibold' : '' }}">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>
                    <span>Credits Reports</span>
                </a>
                <a href="{{ route('reports.expenditures') }}" 
                   class="flex items-center hover:text-green-400 {{ request()->routeIs('reports.expenditures') ? 'text-green-600 font-semibold' : '' }}">
                    <i class="fas fa-money-bill-wave mr-2"></i>
                    <span>Expenditure Reports</span>
                </a>
                <a href="{{ route('reports.payroll') }}" 
                   class="flex items-center hover:text-green-400 {{ request()->routeIs('reports.payroll') ? 'text-green-600 font-semibold' : '' }}">
                    <i class="fas fa-file-invoice mr-2"></i>
                    <span>Payroll Reports</span>
                </a>
                <a href="{{ route('reports.profit') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-dollar-sign mr-2"></i><span> Profit Reports</span>
                </a>
                <a href="{{ route('reports.stock.lots') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-boxes-stacked mr-2"></i><span> Stock Reports</span>
                </a>
                <a href="{{ route('reports.expiry') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-calendar-xmark mr-2"></i><span> Expiry Reports</span>
                </a>
                <a href="{{ route('reports.loss') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-exclamation-circle mr-2"></i><span> Loss/Damage Reports</span>
                </a>
            </div>
        </details>
        @endrole

        <!-- Users Management -->
         @role ('Super Admin|Admin')
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-user-cog"></i>
                <span class="ml-3">Users Management</span>
            </summary>
            <div class="ml-6 mt-2 space-y-1 text-l">
                <a href="{{ route('users.create') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-user-plus mr-2"></i><span> Add New User</span>
                </a>
                <a href="{{ route('users.index') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-user-friends mr-2"></i><span> User List</span>
                </a>
                {{-- 
                <a href="{{ route('users.activity') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-clipboard-list mr-2"></i><span> Activity Log</span>
                </a>
                --}}
            </div>
        </details>
        @endrole

        <!-- Settings -->
         @role ('Super Admin|Admin')
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-cog"></i>
                <span class="ml-3">Settings</span>
            </summary>
            <div class="ml-6 mt-2 space-y-1 text-l">
                <a href="{{ route('settings.shop') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-store mr-2"></i><span> Shop Information</span>
                </a>
                <a href="{{ route('settings.tax') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-percent mr-2"></i><span> Tax Settings</span>
                </a>
                <a href="{{ route('settings.currency') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-coins mr-2"></i><span> Currency Settings</span>
                </a>
                <a href="{{ route('settings.receipt') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-file-invoice-dollar mr-2"></i><span> Receipt Settings</span>
                </a>
            </div>
        </details>
        @endrole

        <!-- Backup & Restore -->
         @role ('Super Admin|Admin')
        <details>
            <summary class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600">
                <i class="fas fa-database"></i>
                <span class="ml-3">Backup & Restore</span>
            </summary>
            <div class="ml-6 mt-2 space-y-1 text-l">
                <a href="{{ route('backup.download.page') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-download mr-2"></i><span> Download Backup</span>
                </a>
                <a href="{{ route('backup.restore') }}" class="flex items-center hover:text-green-400">
                    <i class="fas fa-upload mr-2"></i><span> Restore Data</span>
                </a>
            </div>
        </details>
        @endrole

        <!-- Logout -->
        <a href="{{ route('logout') }}" class="flex items-center text-lg px-3 py-2 rounded hover:bg-green-600"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-right-from-bracket"></i>
            <span class="ml-3">Logout</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </nav>

    <!-- Profile -->
    <div class="p-4 border-t border-gray-800 text-sm text-gray-300">
        <div class="flex items-center">
            <i class="fas fa-user-circle text-lg"></i>
            <span class="ml-3">{{ Auth::user()->name ?? 'Guest' }}</span>
        </div>
    </div>
</aside>
