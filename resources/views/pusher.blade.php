<!DOCTYPE html>
<head>
    <title>Pusher Test</title>
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    {{--    <script src="js/app.js"></script>--}}

    <script>

        Pusher.logToConsole = true;

        var pusher = new Pusher('d58ca907a463e459b29c', {
            cluster: 'mt1'
        });

        var channel = pusher.subscribe('replacement-16');
        channel.bind('App\\Events\\ChangeReplacementStatusEvent', function(data) {
            alert(JSON.stringify(data));
        });

    </script>
</head>
<body>
<h1>Pusher Test</h1>
<p>
    Try publishing an event to channel <code>my-channel</code>
    with event name <code>my-event</code>.
</p>
</body>
<script>

    const relatedApps =  navigator.getInstalledRelatedApps();
    console.log(relatedApps.length);
    relatedApps.forEach((app) => {
        console.log(app.id, app.platform, app.url);
    });
</script>
