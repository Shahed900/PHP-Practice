<?php

require "includes/header.php"

?>



<div class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-xl shadow-md p-6">
            <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">কন্টাক্ট পেজ</h1>

            <form action="contact_post.php" method="post" class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">আপনার নাম</label>
                    <input type="text" id="name" name="name" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">ইমেইল ঠিকানা</label>
                    <input type="email" id="email" name="email" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">বিষয়</label>
                    <input type="text" id="subject" name="subject"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">বার্তা</label>
                    <textarea id="message" name="message" rows="4" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition duration-200">
                    পাঠিয়ে দিন
                </button>
            </form>
        </div>
    </div>



<?php

require "includes/footer.php"

?>