<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!-- User details -->
        <div class="user-profile text-center mt-3">
            <div class="">
                <img src="{{ asset('theme/images/users/default.png') }}" alt=""
                    class="avatar-md rounded-circle">
            </div>
            <div class="mt-3">
                <h4 class="font-size-16 mb-1">{{ auth()->user()->nama }}</h4>
                <span class="text-muted"><i class="ri-record-circle-line align-middle font-size-14 text-success"></i>
                    Online</span>
            </div>
        </div>

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">

                <li class="menu-title">Menu Utama</li>

                {{-- GURU BK --}}
                @if(auth()->user()->role == 'guru_bk')
                <li class="{{ request()->segment(2) == 'dashboard' ? 'mm-active' : '' }}">
                    <a href="{{ route('guru_bk.dashboard') }}"
                        class="waves-effect {{ request()->segment(2) == 'dashboard' ? 'active' : '' }}">
                        <i class="ri-dashboard-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'jadwal_konseling' ? 'mm-active' : '' }}">
                    <a href="{{ route('jadwal_konseling.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'jadwal_konseling' ? 'active' : '' }}">
                        <i class="ri-calendar-line"></i>
                        <span>Jadwal Konseling</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'konseling' ? 'mm-active' : '' }}">
                    <a href="{{ route('konseling.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'konseling' ? 'active' : '' }}">
                        <i class="ri-chat-3-line"></i>
                        <span>Bimbingan Konseling</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'kelas' ? 'mm-active' : '' }}">
                    <a href="{{ route('kelas.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'kelas' ? 'active' : '' }}">
                        <i class="ri-folders-line"></i>
                        <span>Kelas</span>
                    </a>
                </li>

                <li class="menu-title">Data Master</li>

                <li class="{{ request()->segment(2) == 'guru_bk' ? 'mm-active' : '' }}">
                    <a href="{{ route('guru_bk.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'guru_bk' ? 'active' : '' }}">
                        <i class="ri-user-voice-line"></i>
                        <span>Guru BK</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'wali_kelas' ? 'mm-active' : '' }}">
                    <a href="{{ route('wali_kelas.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'wali_kelas' ? 'active' : '' }}">
                        <i class="ri-user-star-line"></i>
                        <span>Wali Kelas</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'siswa' ? 'mm-active' : '' }}">
                    <a href="{{ route('siswa.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'siswa' ? 'active' : '' }}">
                        <i class="ri-team-line"></i>
                        <span>Siswa</span>
                    </a>
                </li>
                @endif

                {{-- WALI KELAS --}}
                @if(auth()->user()->role == 'wali_kelas')
                <li class="{{ request()->segment(2) == 'dashboard' ? 'mm-active' : '' }}">
                    <a href="{{ route('wali_kelas.dashboard') }}"
                        class="waves-effect {{ request()->segment(2) == 'dashboard' ? 'active' : '' }}">
                        <i class="ri-dashboard-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'siswa' ? 'mm-active' : '' }}">
                    <a href="{{ route('wali.siswa.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'siswa' ? 'active' : '' }}">
                        <i class="ri-team-line"></i>
                        <span>Siswa</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'konseling' ? 'mm-active' : '' }}">
                    <a href="{{ route('wali_kelas.konseling.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'konseling' ? 'active' : '' }}">
                        <i class="ri-chat-3-line"></i>
                        <span>Riwayat Bimbingan</span>
                    </a>
                </li>
                @endif

                {{-- SISWA --}}
                @if(auth()->user()->role == 'siswa')
                <li class="{{ request()->segment(2) == 'dashboard' ? 'mm-active' : '' }}">
                    <a href="{{ route('siswa.dashboard') }}"
                        class="waves-effect {{ request()->segment(2) == 'dashboard' ? 'active' : '' }}">
                        <i class="ri-dashboard-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'jadwal' ? 'mm-active' : '' }}">
                    <a href="{{ route('jadwal.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'jadwal' ? 'active' : '' }}">
                        <i class="ri-calendar-line"></i>
                        <span>Jadwal</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'konseling' ? 'mm-active' : '' }}">
                    <a href="{{ route('siswa.konseling.index') }}"
                        class="waves-effect {{ request()->segment(2) == 'konseling' ? 'active' : '' }}">
                        <i class="ri-chat-3-line"></i>
                        <span>Riwayat Bimbingan</span>
                    </a>
                </li>
                @endif

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
