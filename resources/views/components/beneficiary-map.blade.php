@props(['locations' => [], 'height' => '400px', 'centerLat' => 14.5995, 'centerLng' => 120.9842, 'zoom' => 10])

<div
    x-data="{
        map: null,
        markers: [],
        initMap() {
            if (typeof L === 'undefined') {
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                document.head.appendChild(link);
                const script = document.createElement('script');
                script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                script.onload = () => this.renderMap();
                document.head.appendChild(script);
            } else {
                this.renderMap();
            }
        },
        renderMap() {
            if (this.map) this.map.remove();
            this.map = L.map($refs.mapContainer).setView([{{ $centerLat }}, {{ $centerLng }}], {{ $zoom }});
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; <a href=\"https://openstreetmap.org/copyright\">OSM</a>'
            }).addTo(this.map);
            const locs = {{ Js::from($locations->toArray()) }};
            locs.forEach(loc => {
                if (loc.lat && loc.lng) {
                    const count = loc.count || 1;
                    const size = Math.min(40, Math.max(20, count * 5));
                    const marker = L.circleMarker([loc.lat, loc.lng], {
                        radius: size / 3,
                        fillColor: '#1E3A8A',
                        color: '#ffffff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.7
                    }).addTo(this.map);
                    marker.bindPopup(`<strong>${loc.barangay || 'Area'}</strong><br>Beneficiaries: ${count}`);
                }
            });
            if (locs.length > 0) {
                const bounds = L.featureGroup(this.markers).getBounds();
                if (bounds.isValid()) this.map.fitBounds(bounds, { padding: [50, 50] });
            }
        }
    }"
    x-init="initMap()"
    class="rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm"
    role="application"
    aria-label="Beneficiary map"
>
    <div x-ref="mapContainer" style="height: {{ $height }}; width: 100%;" class="z-0"></div>
</div>
