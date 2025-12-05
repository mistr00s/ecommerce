<div class="bg-gray-50 dark:bg-slate-900 py-12">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">My Account</h1>
      <p class="text-gray-600 dark:text-gray-400">Manage your profile and preferences</p>
    </div>

    <!-- Profile Card -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm p-8 mb-8">
      
      @if($message)
        <div class="mb-4 p-4 bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg">
          <p class="text-green-700 dark:text-green-200">{{ $message }}</p>
        </div>
      @endif

      <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white">Profile Information</h2>
        <button 
          wire:click="toggleEdit"
          class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg transition">
          {{ $isEditing ? 'Cancel' : 'Edit Profile' }}
        </button>
      </div>

      @if($isEditing)
        <!-- Edit Form -->
        <form wire:submit.prevent="saveProfile" class="space-y-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Full Name
            </label>
            <input 
              type="text" 
              wire:model="name"
              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-600"
              placeholder="Your full name"
            />
            @error('name')
              <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
            @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Email Address
            </label>
            <input 
              type="email" 
              wire:model="email"
              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-600"
              placeholder="your@email.com"
            />
            @error('email')
              <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
            @enderror
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Phone Number (Optional)
            </label>
            <input 
              type="tel" 
              wire:model="phone"
              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-600"
              placeholder="+63 9XX XXXX XXX"
            />
            @error('phone')
              <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
            @enderror
          </div>

          <button 
            type="submit"
            class="w-full px-4 py-3 bg-orange-600 hover:bg-orange-700 text-white font-medium rounded-lg transition">
            Save Changes
          </button>
        </form>
      @else
        <!-- Display Mode -->
        <div class="space-y-6">
          <div class="pb-4 border-b border-gray-200 dark:border-gray-700">
            <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Full Name</label>
            <p class="text-lg text-gray-900 dark:text-white mt-1">{{ $name }}</p>
          </div>

          <div class="pb-4 border-b border-gray-200 dark:border-gray-700">
            <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Email Address</label>
            <p class="text-lg text-gray-900 dark:text-white mt-1">{{ $email }}</p>
          </div>

          <div class="pb-4">
            <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone Number</label>
            <p class="text-lg text-gray-900 dark:text-white mt-1">{{ $phone ?? 'Not provided' }}</p>
          </div>
        </div>
      @endif
    </div>

    <!-- Quick Links -->
    <div class="grid md:grid-cols-2 gap-6">
      <a href="/my-orders" class="bg-white dark:bg-slate-800 rounded-lg shadow-sm p-6 hover:shadow-md transition">
        <svg class="w-8 h-8 text-orange-600 mb-3" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">My Orders</h3>
        <p class="text-gray-600 dark:text-gray-400">View and track your commissions</p>
      </a>

      <a href="/logout" class="bg-white dark:bg-slate-800 rounded-lg shadow-sm p-6 hover:shadow-md transition">
        <svg class="w-8 h-8 text-orange-600 mb-3" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Logout</h3>
        <p class="text-gray-600 dark:text-gray-400">Sign out of your account</p>
      </a>
    </div>
  </div>
</div>
