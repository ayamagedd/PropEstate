<?php $__env->startSection('title', 'Map Search'); ?>
<?php $__env->startSection('meta_description', 'Search properties by drawing a polygon on the map or filtering by radius. Powered by Google Maps.'); ?>

<?php $__env->startPush('head_scripts'); ?>
<script>
    (function () {
        if (!window.GOOGLE_MAPS_API_KEY) return;
        var s = document.createElement('script');
        s.async = true; s.defer = true;
        s.src = 'https://maps.googleapis.com/maps/api/js?key=' +
                encodeURIComponent(window.GOOGLE_MAPS_API_KEY) +
                '&libraries=places,drawing&callback=initMapSearch';
        document.head.appendChild(s);
    })();
</script>
<style>
    #mapSearchCanvas { width: 100%; height: 70vh; border-radius: 10px; }
    .map-toolbar { display:flex; gap:.5rem; flex-wrap:wrap; margin-bottom:.75rem; }
    .map-result { border:1px solid #e5e7eb; padding:.6rem .75rem; border-radius:8px; margin-bottom:.5rem; }
    .map-result h6 { margin:0 0 .15rem; font-size:.95rem; }
    .map-result small { color:#64748b; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-4">
    <div class="d-flex align-items-center mb-3">
        <h2 class="me-3 mb-0"><i class="fas fa-map-marked-alt me-2 text-primary"></i>Map Search</h2>
        <span class="text-muted">Draw a polygon or apply a radius around a point.</span>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="map-toolbar">
                <button class="btn btn-primary btn-sm" id="btnPolygon"><i class="fas fa-draw-polygon"></i> Draw polygon</button>
                <button class="btn btn-outline-primary btn-sm" id="btnRadius"><i class="fas fa-bullseye"></i> Set radius point</button>
                <div class="input-group input-group-sm" style="width:auto">
                    <span class="input-group-text">Radius (km)</span>
                    <input type="number" id="radiusKm" class="form-control" value="5" min="1" max="200" style="width:90px">
                </div>
                <button class="btn btn-success btn-sm" id="btnSearch"><i class="fas fa-search"></i> Search this area</button>
                <button class="btn btn-outline-danger btn-sm" id="btnClear"><i class="fas fa-times"></i> Clear</button>
            </div>
            <div id="mapSearchCanvas" aria-label="Property map" role="application"></div>
        </div>
        <div class="col-lg-4">
            <h5 class="mt-3 mt-lg-0">Results <span id="resultCount" class="badge bg-secondary ms-1">0</span></h5>
            <div id="mapResults"><p class="text-muted small">Draw a polygon or pick a radius, then click "Search this area".</p></div>
        </div>
    </div>
</div>

<script>
let map, drawingManager, currentShape = null, radiusCircle = null, mode = 'polygon';

function initMapSearch() {
    map = new google.maps.Map(document.getElementById('mapSearchCanvas'), {
        center: { lat: 30.0444, lng: 31.2357 }, // Cairo default
        zoom: 11,
        mapTypeControl: true,
        streetViewControl: false
    });

    drawingManager = new google.maps.drawing.DrawingManager({
        drawingMode: null,
        drawingControl: false,
        polygonOptions: {
            fillColor: '#6366f1', fillOpacity: 0.18,
            strokeColor: '#4f46e5', strokeWeight: 2, editable: true, draggable: true
        }
    });
    drawingManager.setMap(map);

    google.maps.event.addListener(drawingManager, 'polygoncomplete', function (poly) {
        if (currentShape) currentShape.setMap(null);
        currentShape = poly;
        drawingManager.setDrawingMode(null);
    });

    map.addListener('click', function (e) {
        if (mode !== 'radius') return;
        if (radiusCircle) radiusCircle.setMap(null);
        var km = parseFloat(document.getElementById('radiusKm').value) || 5;
        radiusCircle = new google.maps.Circle({
            map: map, center: e.latLng, radius: km * 1000,
            fillColor: '#10b981', fillOpacity: 0.15, strokeColor: '#059669', strokeWeight: 2
        });
    });

    document.getElementById('btnPolygon').addEventListener('click', function () {
        mode = 'polygon';
        if (radiusCircle) { radiusCircle.setMap(null); radiusCircle = null; }
        drawingManager.setDrawingMode(google.maps.drawing.OverlayType.POLYGON);
    });
    document.getElementById('btnRadius').addEventListener('click', function () {
        mode = 'radius';
        drawingManager.setDrawingMode(null);
        if (currentShape) { currentShape.setMap(null); currentShape = null; }
    });
    document.getElementById('btnClear').addEventListener('click', clearShapes);
    document.getElementById('btnSearch').addEventListener('click', runSearch);
}

function clearShapes() {
    if (currentShape) { currentShape.setMap(null); currentShape = null; }
    if (radiusCircle) { radiusCircle.setMap(null); radiusCircle = null; }
    document.getElementById('mapResults').innerHTML =
        '<p class="text-muted small">Cleared. Draw again to search.</p>';
    document.getElementById('resultCount').textContent = '0';
}

async function runSearch() {
    let payload = null;
    if (mode === 'polygon' && currentShape) {
        const path = currentShape.getPath().getArray().map(p => ({ lat: p.lat(), lng: p.lng() }));
        if (path.length < 3) { alert('Polygon needs at least 3 points.'); return; }
        payload = { polygon: path };
    } else if (mode === 'radius' && radiusCircle) {
        const c = radiusCircle.getCenter();
        payload = {
            lat: c.lat(),
            lng: c.lng(),
            radius: parseFloat(document.getElementById('radiusKm').value) || 5
        };
    } else {
        alert('Draw a polygon or pick a radius first.');
        return;
    }

    const res = await fetch('<?php echo e(route('api.properties.geosearch')); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
    });

    if (!res.ok) {
        document.getElementById('mapResults').innerHTML =
            '<div class="alert alert-danger small">Search failed (' + res.status + ').</div>';
        return;
    }
    const json = await res.json();
    const items = Array.isArray(json) ? json : (json.properties || json.data || []);
    renderResults(items);
}

function renderResults(items) {
    const box = document.getElementById('mapResults');
    document.getElementById('resultCount').textContent = items.length;
    if (!items.length) {
        box.innerHTML = '<p class="text-muted small">No properties found in that area.</p>';
        return;
    }
    box.innerHTML = items.map(p => `
        <div class="map-result">
            <h6><a href="/properties/${p.slug ?? p.id}">${escapeHtml(p.title)}</a></h6>
            <small>${escapeHtml(p.address || '')}</small><br>
            <strong>$${Number(p.price).toLocaleString()}</strong>
            &middot; ${p.bedrooms} bd &middot; ${p.bathrooms} ba &middot; ${p.area_sqft} sqft
        </div>`).join('');

    // Drop markers
    items.forEach(p => {
        if (!p.latitude || !p.longitude) return;
        new google.maps.Marker({
            position: { lat: +p.latitude, lng: +p.longitude },
            map: map, title: p.title
        });
    });
}

function escapeHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, c => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    })[c]);
}
window.initMapSearch = initMapSearch;
</script>

<?php if(!config('services.google.maps_api_key')): ?>
<div class="alert alert-warning container">
    <strong>Google Maps API key not configured.</strong>
    Set <code>GOOGLE_MAPS_API_KEY</code> in <code>.env</code> to enable interactive map search.
    See <code>docs/google-maps-integration.md</code>.
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win11\Downloads\propestate_enhanced\propestate\resources\views/properties/map-search.blade.php ENDPATH**/ ?>