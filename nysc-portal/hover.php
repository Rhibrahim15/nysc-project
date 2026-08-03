
<script type="text/javascript" charset="utf-8">
jQuery(document).ready(function() {
    $('.pic2').qtip({
        content: 'Click to View Larger Image',
        position: {
            my: 'top left',
            target: 'mouse',
            show: { ready: true },
            viewport: $(window),
            adjust: { x: 10, y: 10 }
        },
        hide: { fixed: true },
        style: 'ui-tooltip-shadow'
    });					

    $('.news').qtip({
        content: 'NYSC Camp News and Announcements',
        position: {
            my: 'top left',
            target: 'mouse',
            show: { ready: true },
            viewport: $(window),
            adjust: { x: 10, y: 10 }
        },
        hide: { fixed: true },
        style: 'ui-tooltip-shadow'
    });					

    $('.about').qtip({
        content: 'Click here to view About NYSC & Administrative Structure',
        position: {
            my: 'top left',
            target: 'mouse',
            show: { ready: true },
            viewport: $(window),
            adjust: { x: 10, y: 10 }
        },
        hide: { fixed: true },
        style: 'ui-tooltip-shadow'
    });	

    $('.calendar').qtip({
        content: 'NYSC Mobilization Timetable & Camp Schedule',
        position: {
            my: 'top left',
            target: 'mouse',
            show: { ready: true },
            viewport: $(window),
            adjust: { x: 10, y: 10 }
        },
        hide: { fixed: true },
        style: 'ui-tooltip-shadow'
    });	

    $('.clearance-btn').qtip({
        content: 'Check PCM Camp Clearance & Platoon Status',
        position: {
            my: 'top left',
            target: 'mouse',
            show: { ready: true },
            viewport: $(window),
            adjust: { x: 10, y: 10 }
        },
        hide: { fixed: true },
        style: 'ui-tooltip-shadow'
    });	

    $('.admin').qtip({
        content: 'Click here to access Camp MIS Admin Dashboard',
        position: {
            my: 'top left',
            target: 'mouse',
            show: { ready: true },
            viewport: $(window),
            adjust: { x: 10, y: 10 }
        },
        hide: { fixed: true },
        style: 'ui-tooltip-shadow'
    });	

    $('.today').qtip({
        content: 'Today is <?php $Today=date("y:m:d"); $new=date("l, F d, Y",strtotime($Today)); echo $new; ?>',
        position: {
            my: 'top left',
            target: 'mouse',
            show: { ready: true },
            viewport: $(window),
            adjust: { x: 10, y: 10 }
        },
        hide: { fixed: true },
        style: 'ui-tooltip-shadow'
    });	
});		
</script>
