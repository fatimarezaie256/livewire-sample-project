<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        @vite('resources/css/app.css')
    </head>
    <body class="">
      <div class="bg-brand w-full min-h-screen flex items-center  flex-col">
        <livewire:navbar/>
        <livewire:book-list/>
      </div>
    </body>
</html>
