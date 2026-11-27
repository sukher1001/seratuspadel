<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">
            <li><a href="{{ route('dashboard') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-app"></i>
                    <span class="nav-text">Bookingan</span>
                </a>
            </li>
            <li><a href="{{ route('transactions.index') }}" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-form"></i>
                    <span class="nav-text">Riwayat Transaksi</span>
                </a>
            </li>
            <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                    <i class="flaticon-table"></i>
                    <span class="nav-text">Master Data</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('court-types.index') }}">Jenis Lapangan</a></li>
                    <li><a href="{{ route('rental-facilities.index') }}">Perlengkapan Tambahan</a></li>
                    <li><a href="{{ route('operating-hours.index') }}">Jam Operasional</a></li>
                    <li><a href="{{ route('customers.index') }}">Customer</a></li>
                    <li><a href="{{ route('menus.index') }}">Menu</a></li>
                </ul>
            </li>
        </ul>
    </div>
</div>
