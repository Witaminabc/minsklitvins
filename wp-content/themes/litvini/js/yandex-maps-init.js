document.addEventListener('DOMContentLoaded', function() {
	ymaps.ready(init);

	function init() {
		var myMap = new ymaps.Map('map', {
			center: polygonData.center,
			zoom: polygonData.zoom
		});

		function createPolygon(coords, fillColor, strokeColor, strokeWidth, strokeOpacity, opacity) {
			return new ymaps.Polygon([coords], {}, {
				fillColor: fillColor,
				strokeColor: strokeColor,
				strokeWidth: strokeWidth,
				opacity: opacity,
				strokeOpacity: strokeOpacity
			});
		}

		Object.keys(polygonData.zones).forEach(function(zone) {
			if (polygonData.zones[zone].length > 0) {
				var colorSettings = {
					// Заливка, бордер, толщина, прозрачность бордера
					'green': ['#56DB40', '#1BAD03', 3, 0.8],
					'yellow': ['#FFD21E', '#FF931E', 3, 0.8],
					'red': ['#ED4543', '#ED4543', 3, 0.8]
				};

				var settings = colorSettings[zone];

				coords = polygonData.zones[zone];
				fillColor = settings[0];
				strokeColor = settings[1];
				strokeWidth = settings[2];
				strokeOpacity = settings[3];
				opacity = 0.4;

				myMap.geoObjects.add(createPolygon(coords, fillColor, strokeColor, strokeWidth, strokeOpacity,  opacity));
			}
		});
	}
});

