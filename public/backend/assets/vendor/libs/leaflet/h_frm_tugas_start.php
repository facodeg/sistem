<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
$date = R::isoDateTime();
?>
<div class="card card-warning card-outline">
    <div class="card-header">
        <h3 class="card-title">Peta Lokasi</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-lg-12" id="my_Map" style="width:100%;height:380px; display:none;">
            </div>
        </div>
    </div>
    <div class="card-footer">
        <!-- <p id="my_kordinat">..</p> -->
        <h6>Perkiraan Jarak</h6>
        <p id="lbl__kordinat">..</p>
    </div>
</div>
<script src="<?=base_url(); ?>asset/admin/plugins/leaflet/leaflet.js"></script>
<script src="<?=base_url(); ?>asset/admin/plugins/leaflet/leaflet-src.js"></script>
<script src="<?=base_url(); ?>asset/admin/plugins/leaflet/Control.Geocoder.js"></script>
<script type="text/javascript">
var selectedId;
var eleFocus;
var billingId = false;
var objSetting = {
    id: null,
    latitude: -6.570225213891894,
    longitude: 106.8135651466479,
    latitudeUs: 0,
    longitudeUs: 0,
    radius: 0,
    lokasi: 0,
    jarak: 0,
    meter: 0,
    orderId: null
}
var locations = [];
var live_operator = [];
$(document).ready(function() {

    get_setting_gps();
    // Initialize and add the map
    var marker, circle, accuracy;

    function get_setting_gps() {
        var idContainer = $('#my_Map');
        idContainer.show();

        var popup = L.popup().setContent('Lokasi Kantor');

        var map = L.map('my_Map').setView([objSetting.latitude, objSetting.longitude], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var m1 = L.marker(new L.LatLng(objSetting.latitude, objSetting.longitude), {
            draggable: false,
            minZoom: 15,
            maxZoom: 5,
            renderer: L.canvas(),
            attributionControl: true,
        }).addTo(map);

        circle = L.circle([m1.getLatLng().lat, m1.getLatLng().lng], {
            radius: 300
        })

        var featureGroup = L.featureGroup([m1, circle]).addTo(map)
        map.fitBounds(featureGroup.getBounds())
        m1.bindPopup(popup);
        m1.openPopup();

        L.Control.geocoder().addTo(map);

        if (!navigator.geolocation) {
            console.log("Your browser doesn't support geolocation feature!")
        } else {
            setInterval(() => {
                navigator.geolocation.getCurrentPosition(getPosition)
            }, 5000);

        };

        function getPosition(position) {
            // console.log(position)
            marker = L.marker(new L.LatLng(position.coords.latitude, position.coords.longitude), {
                draggable: false,
                minZoom: 15,
                maxZoom: 5,
                renderer: L.canvas(),
                attributionControl: true,
            }).addTo(map);

            objSetting.latitudeUs = marker.getLatLng().lat
            objSetting.longitudeUs = marker.getLatLng().lng
            accuracy = position.coords.accuracy;

            objSetting.radius = distance(objSetting.latitude, objSetting.longitude, objSetting.latitudeUs,
                objSetting.longitudeUs, "K");
            objSetting.meter = Math.round(objSetting.radius * 1000);
            objSetting.jarak = Math.round(objSetting.meter / 1000);
            $("#lbl__kordinat").html("Titik Lokasi Anda " + objSetting.meter + " Meter ± (" + objSetting.jarak +
                " Km) Dari Kantor");

            myLocation();
        }


        function myLocation() {
            if (marker) {
                map.removeLayer(marker)
            }
            var Idriver = L.icon({
                iconUrl: '<?= base_url('asset/images/utility/truck.png')?>',
                iconSize: [45, 35]
            });
            marker = new L.marker([marker.getLatLng().lat, marker.getLatLng().lng], {
                icon: Idriver
            }).addTo(map);

            marker.bindPopup(L.popup().setContent('Posisi Saya..'));
            marker.openPopup();

            objSetting.radius = distance(objSetting.latitude, objSetting.longitude, marker.getLatLng().lat,
                marker.getLatLng().lng, "K");

            objSetting.meter = Math.round(objSetting.radius * 1000);
            objSetting.jarak = Math.round(objSetting.meter / 1000);
            $("#lbl__kordinat").html("Titik Lokasi Anda " + objSetting.meter + " Meter ±(" + objSetting.jarak +
                " Km) Dari Kantor");
        }
    }



    function distance(lat1, lon1, lat2, lon2, unit) {
        var rad = function(x) {
            return x * Math.PI / 180;
        };
        var Plokasi = rad(lat1) /* Pointing Lokasi  */
        var Puser = rad(lat2) /* Pointing User */
        var theta = lon1 - lon2 /* Jarak Lokasi dikurang Jarak User */
        var radtheta = rad(theta) /* Jarak Lokasi dikurang Jarak User Di Konversi numerik */
        var dist = Math.sin(Plokasi) * Math.sin(Puser) + Math.cos(Plokasi) * Math.cos(Puser) * Math
            .cos(radtheta);
        dist = Math.acos(dist)
        dist = dist * 180 / Math.PI
        dist = dist * 60 * 1.1515
        if (unit == "K") {
            dist = dist * 1.609344
        }
        if (unit == "N") {
            dist = dist * 0.8684
        }
        return dist
    }

    $.alert_swal = function($info, $message, $alert) {
        Swal.fire({
            icon: $alert,
            title: $info,
            text: $message,
            confirmButtonText: "OK",
            focusConfirm: true
        }).then((result) => {
            if (result.value) {
                $('#tab-data a[href="#Data-List"]').trigger('click');
                $("#tblData").dataTable().fnDraw();
            }
        })
    }
});
</script>