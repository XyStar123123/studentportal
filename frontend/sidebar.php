        <aside class="w-64 bg-white shadow-[4px_4px_10px_rgba(0,0,0,0.3)] z-9999 text-black shadow-lg flex flex-col">
            <!-- Profile Section (Top) -->
            <div class="p-4 border-b border-[rgba(0,0,0,.2)] flex items-center space-x-3 relative">
                <img src="https://via.placeholder.com/40" alt="Profile" class="w-10 h-10 rounded-full border-2 border-[rgba(0,0,0,.1)]">
                <div>
                    <h1 class="text-lg font-bold truncate">John Doe</h1>
                    <p class="text-xs text-black truncate">XII RPL 2</p>
                </div>
                <button id="closeBtn" class="lg:hidden absolute right-4 text-gray-500 hover:text-gray-700" >
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
            
            <!-- Scrollable Navigation Links -->
            <nav class="flex-1 overflow-y-auto py-2">
                <!-- Personal Section -->
                <div class="px-4 py-2">
                    <h3 class="text-xs uppercase font-semibold text-black tracking-wider">Personal</h3>
                </div>
                <ul>
                    <li class="mb-1">
                        <a href="dashboard.html" class="block py-2 px-4 hover:bg-[rgba(0,0,0,.2)] rounded mx-2">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="grade.html" class="block py-2 px-4 hover:bg-[rgba(0,0,0,.2)] rounded mx-2">
                            <i class="fas fa-book mr-2"></i> My Grades
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="#" class="block py-2 px-4 hover:bg-[rgba(0,0,0,.2)] rounded mx-2">
                            <i class="fas fa-tasks mr-2"></i> My Tasks
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="#" class="block py-2 px-4 hover:bg-[rgba(0,0,0,.2)] rounded mx-2">
                            <i class="fas fa-calendar-check mr-2"></i> My Attendance
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="#" class="block py-2 px-4 hover:bg-[rgba(0,0,0,.2)] rounded mx-2">
                            <i class="fas fa-money-bill-wave mr-2"></i> My Tuition
                        </a>
                    </li>
                </ul>
                
                <!-- School Section -->
                <div class="px-4 py-2 mt-4">
                    <h3 class="text-xs uppercase font-semibold text-black tracking-wider">School</h3>
                </div>
                <ul>
                    <li class="mb-1">
                        <a href="#" class="block py-2 px-4 hover:bg-[rgba(0,0,0,.2)] rounded mx-2">
                            <i class="fas fa-calendar-alt mr-2"></i> School Events
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="#" class="block py-2 px-4 hover:bg-[rgba(0,0,0,.2)] rounded mx-2">
                            <i class="fas fa-clock mr-2"></i> Class Timetable
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="#" class="block py-2 px-4 hover:bg-[rgba(0,0,0,.2)] rounded mx-2">
                            <i class="fas fa-trophy mr-2"></i> Leaderboards
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="#" class="block py-2 px-4 hover:bg-[rgba(0,0,0,.2)] rounded mx-2">
                            <i class="fas fa-bullhorn mr-2"></i> Announcements
                        </a>
                    </li>
                </ul>
            </nav>
            
            <!-- Theme + Logout Section (Bottom) -->
            <div class="border-t border-[rgba(0,0,0,.3)] p-4">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm">Theme:</span>
                    <select class="bg-white text-black text-sm rounded px-2 py-1 border border-[rgba(0,0,0,.3)] focus:outline-none" id="dropdown">
                        <option value="light" selected>Light</option>
                        <option value="dark">Dark</option>
                        <option value="system">System</option>
                    </select>
                </div>
                <button class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded flex items-center justify-center">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </button>
            </div>
        </aside>