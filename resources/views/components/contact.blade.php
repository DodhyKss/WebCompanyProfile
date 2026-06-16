<section id="contact" class="py-24 bg-white dark:bg-gray-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">

            <!-- Contact Info & Map -->
            <div>
                <h2 class="text-primary font-semibold tracking-wide uppercase text-sm mb-3">Get In Touch</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-8">Let's Work Together</h3>

                <div class="space-y-8 mb-10">
                    @if(isset($contactInfo['address']))
                        <div class="flex items-start">
                            <div
                                class="flex-shrink-0 w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center text-primary text-xl">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Our Location</h4>
                                <p class="text-gray-600 dark:text-gray-400">{{ $contactInfo['address'] }}</p>
                            </div>
                        </div>
                    @endif

                    @if(isset($contactInfo['email']))
                        <div class="flex items-start">
                            <div
                                class="flex-shrink-0 w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center text-primary text-xl">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Email Us</h4>
                                <a href="mailto:{{ $contactInfo['email'] }}"
                                    class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors">{{ $contactInfo['email'] }}</a>
                            </div>
                        </div>
                    @endif

                    @if(isset($contactInfo['phone']))
                        <div class="flex items-start">
                            <div
                                class="flex-shrink-0 w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center text-primary text-xl">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Call Us</h4>
                                <a href="tel:{{ $contactInfo['phone'] }}"
                                    class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors">{{ $contactInfo['phone'] }}</a>
                            </div>
                        </div>
                    @endif
                </div>

                @if(isset($contactInfo['google_maps_embed']))
                    <div class="w-full h-64 rounded-2xl overflow-hidden shadow-md">
                        {!! $contactInfo['google_maps_embed'] !!}
                    </div>
                @endif
            </div>

            <!-- Contact Form -->
            <div
                class="bg-card text-card-text relative overflow-hidden p-8 sm:p-12 rounded-[2rem] shadow-2xl border border-gray-200 dark:border-gray-700/50 group">
                <!-- Background ambient glow -->
                <div
                    class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-primary/20 rounded-full blur-3xl opacity-50 group-hover:opacity-100 transition-opacity duration-700">
                </div>
                <div
                    class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 bg-secondary/20 rounded-full blur-3xl opacity-50 group-hover:opacity-100 transition-opacity duration-700">
                </div>

                <div class="relative z-10">
                    <h4 class="text-3xl font-extrabold mb-2">Send us a message</h4>
                    <p class="opacity-80 mb-8">We'd love to hear from you. Fill out the form below and we'll get back to
                        you shortly.</p>

                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        <div class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold opacity-90 mb-2">Full Name <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" required
                                    class="w-full px-5 py-4 rounded-xl border border-gray-200 dark:border-gray-600/50 bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-300"
                                    placeholder="John Doe">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label for="email" class="block text-sm font-semibold opacity-90 mb-2">Email Address
                                        <span class="text-red-500">*</span></label>
                                    <input type="email" name="email" id="email" required
                                        class="w-full px-5 py-4 rounded-xl border border-gray-200 dark:border-gray-600/50 bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-300"
                                        placeholder="john@example.com">
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-semibold opacity-90 mb-2">Phone
                                        Number</label>
                                    <input type="text" name="phone" id="phone"
                                        class="w-full px-5 py-4 rounded-xl border border-gray-200 dark:border-gray-600/50 bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-300"
                                        placeholder="+1 (555) 000-0000">
                                </div>
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-semibold opacity-90 mb-2">Subject</label>
                                <input type="text" name="subject" id="subject"
                                    class="w-full px-5 py-4 rounded-xl border border-gray-200 dark:border-gray-600/50 bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-300"
                                    placeholder="How can we help?">
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-semibold opacity-90 mb-2">Message <span
                                        class="text-red-500">*</span></label>
                                <textarea name="message" id="message" rows="5" required
                                    class="w-full px-5 py-4 rounded-xl border border-gray-200 dark:border-gray-600/50 bg-white/50 dark:bg-gray-900/50 backdrop-blur-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary transition-all duration-300 resize-none"
                                    placeholder="Write your message here..."></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-gradient-to-r from-primary to-secondary hover:from-primary-dark hover:to-primary text-white font-bold py-4 px-8 rounded-xl transition-all duration-500 transform hover:-translate-y-1 hover:shadow-xl flex items-center justify-center group overflow-hidden relative">
                                <span
                                    class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-56 group-hover:h-56 opacity-10"></span>
                                <span class="relative">Send Message</span>
                                <i
                                    class="fas fa-paper-plane ml-3 relative group-hover:translate-x-2 group-hover:-translate-y-2 transition-transform duration-300"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

    </div>
</section>