<!DOCTYPE html>
<html>
<head>
    <title>Test Livewire Load</title>
    @livewireStyles
</head>
<body>
    <h1>Test Livewire</h1>
    
    @livewireScripts
    
    <script>
        console.log('=== LIVEWIRE TEST ===');
        console.log('Livewire object:', typeof Livewire);
        
        document.addEventListener('livewire:initialized', () => {
            console.log('✅ Livewire initialized successfully!');
            console.log('Livewire version:', Livewire.version);
        });
        
        // Test setelah 1 detik
        setTimeout(() => {
            if (typeof Livewire !== 'undefined') {
                console.log('✅ Livewire available after 1s');
            } else {
                console.error('❌ Livewire NOT available after 1s');
            }
        }, 1000);
    </script>
</body>
</html>
