@extends('layout.app')
@section('content')
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                    Dashboard</h1>
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Dashboard</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid" style="font-size: 13px !important;">
        <div id="kt_app_content_container" class="app-container container-fluid">
            <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
                <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4 my-4">
                    <div class="card widget-icon-box">
                        <div class="card-body">
                            <div class="d-flex justify-content-between goTo" data-action="{{ route('admin.user.list') }}">
                                <div class="flex-grow-1 overflow-hidden">
                                    <h5 class="text-muted text-uppercase fs-13 mt-0" title="Number of Customers">Users</h5>
                                    <h3 class="my-3">{{ $details['userCount'] }}</h3>
                                    <p class="mb-0 text-muted text-truncate">
                                        <span
                                            class="badge bg-success text-white me-1">{{ $details['todayRegisteredUserCount'] }}</span>
                                        <span>Today's Registration</span>
                                    </p>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span
                                        class="avatar-title text-bg-success rounded rounded-3 fs-3 widget-icon-box-avatar shadow">
                                        <i class="fa-solid fa-user"></i>
                                    </span>
                                </div>
                            </div>
                        </div> <!-- end card-body-->
                    </div>
                </div>
                <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4 my-4">
                    <div class="card widget-icon-box">
                        <div class="card-body">
                            <div class="d-flex justify-content-between goTo"
                                data-action="{{ route('admin.feed-with-post.list') }}">
                                <div class="flex-grow-1 overflow-hidden">
                                    <h5 class="text-muted text-uppercase fs-13 mt-0" title="Number of Posts">Posts</h5>
                                    <h3 class="my-3">{{ $details['postCount'] }}</h3>
                                    <p class="mb-0 text-muted text-truncate">
                                        <span
                                            class="badge bg-info text-white me-1">{{ $details['todayAddedPostCount'] }}</span>
                                        <span>Today's Post</span>
                                    </p>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span
                                        class="avatar-title text-bg-info rounded rounded-3 fs-3 widget-icon-box-avatar shadow">
                                        <i class="fa-solid fa-tent"></i>
                                    </span>
                                </div>
                            </div>
                        </div> <!-- end card-body-->
                    </div>
                </div>

                <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4 my-4">
                    <div class="card widget-icon-box">
                        <div class="card-body">
                            <div class="d-flex justify-content-between goTo"
                                data-action="{{ route('admin.product.list') }}">
                                <div class="flex-grow-1 overflow-hidden">
                                    <h5 class="text-muted text-uppercase fs-13 mt-0" title="Number of products">Products
                                    </h5>
                                    <h3 class="my-3">{{ $details['productCount'] }}</h3>
                                    <p class="mb-0 text-muted text-truncate">
                                        <span
                                            class="badge bg-danger text-white me-1">{{ $details['todayAddedProductCount'] }}</span>
                                        <span>Today's Product</span>
                                    </p>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span
                                        class="avatar-title text-bg-danger rounded rounded-3 fs-3 widget-icon-box-avatar shadow">
                                        <i class="fa-solid fa-images"></i>
                                    </span>
                                </div>
                            </div>
                        </div> <!-- end card-body-->
                    </div>
                </div>

                <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4 my-4">
                    <div class="card widget-icon-box">
                        <div class="card-body">
                            <div class="d-flex justify-content-between goTo" data-action="{{ route('admin.reel.list') }}">
                                <div class="flex-grow-1 overflow-hidden">
                                    <h5 class="text-muted text-uppercase fs-13 mt-0" title="Number of Reels">Reels</h5>
                                    <h3 class="my-3">{{ $details['reelCount'] }}</h3>
                                    <p class="mb-0 text-muted text-truncate">
                                        <span
                                            class="badge bg-primary text-white me-1">{{ $details['todayAddedReelCount'] }}</span>
                                        <span>Today's Reel</span>
                                    </p>

                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span
                                        class="avatar-title text-bg-primary rounded rounded-3 fs-3 widget-icon-box-avatar shadow">
                                        <i class="fa-brands fa-freebsd"></i>
                                    </span>
                                </div>
                            </div>
                        </div> <!-- end card-body-->
                    </div>
                </div>
                <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4 my-4">
                    <div class="card widget-icon-box">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div class="flex-grow-1 overflow-hidden">
                                    <h5 class="text-muted text-uppercase fs-13 mt-0" title="Revenue">Revenue</h5>
                                    <h3 class="my-3">{{ getCurrency() }}{{ $details['totalRevenue'] ?? 0 }}</h3>
                                    <p class="mb-0 text-muted text-truncate">
                                        <span class="badge bg-warning text-white me-1">{{ getCurrency() }}{{ $details['todayRevenue'] ?? 0 }}</span>
                                        <span>Today's Revenue</span>
                                    </p>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span
                                        class="avatar-title text-bg-warning rounded rounded-3 fs-3 widget-icon-box-avatar shadow">
                                        <i class="fa-solid fa-sack-dollar"></i>
                                    </span>
                                </div>
                            </div>
                        </div> <!-- end card-body-->
                    </div>
                </div>

                <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4 my-4">
                    <div class="card widget-icon-box">
                        <div class="card-body">
                            <div class="d-flex justify-content-between goTo" data-action="{{ route('admin.order.list') }}">
                                <div class="flex-grow-1 overflow-hidden">
                                    <h5 class="text-muted text-uppercase fs-13 mt-0" title="Orders">Orders</h5>
                                    <h3 class="my-3">{{ $details['totalOrderCount'] ?? 0 }}</h3>
                                    <p class="mb-0 text-muted text-truncate">
                                        <span class="badge bg-dark text-white me-1">{{ $details['todayOrderCount'] ?? 0 }}</span>
                                        <span>Today's Order</span>
                                    </p>
                                </div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span
                                        class="avatar-title text-bg-dark rounded rounded-3 fs-3 widget-icon-box-avatar shadow">
                                        <i class="fa-solid fa-wallet"></i>
                                    </span>
                                </div>
                            </div>
                        </div> <!-- end card-body-->
                    </div>
                </div>
                {{-- <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4 my-4">
                    <div class="card widget-icon-box">
                        <div class="card-body">
                            <div id="chartdiv1" style="height:300px"></div>
                        </div> <!-- end card-body-->
                    </div>
                </div> --}}
                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 my-4">
                    <div class="card widget-icon-box">
                        <div class="card-body">
                            <div id="chartdiv" style="height:300px"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <script>
        // am5.ready(function() {

        //     // Create root and chart
        //     var root = am5.Root.new("chartdiv1");

        //     root.setThemes([
        //         am5themes_Animated.new(root)
        //     ]);

        //     var chart = root.container.children.push(
        //         am5percent.PieChart.new(root, {
        //             layout: root.verticalLayout
        //         })
        //     );

        //     // Create series
        //     var series = chart.series.push(
        //         am5percent.PieSeries.new(root, {
        //             valueField: "percent",
        //             categoryField: "type",
        //             fillField: "color",
        //             alignLabels: false
        //         })
        //     );

        //     series.slices.template.set("templateField", "sliceSettings");
        //     series.labels.template.set("radius", 30);

        //     // Set up click events
        //     series.slices.template.events.on("click", function(event) {
        //         console.log(event.target.dataItem.dataContext)
        //         if (event.target.dataItem.dataContext.id != undefined) {
        //             selected = event.target.dataItem.dataContext.id;
        //         } else {
        //             selected = undefined;
        //         }
        //         series.data.setAll(generateChartData());
        //     });

        //     // Define data
        //     var selected;
        //     var types = [{
        //         type: "Current Month",
        //         percent: 70,
        //         color: series.get("colors").getIndex(0),
        //         subs: [{
        //             type: "Oil",
        //             percent: 15
        //         }, {
        //             type: "Coal",
        //             percent: 35
        //         }, {
        //             type: "Nuclear",
        //             percent: 20
        //         }]
        //     }, {
        //         type: "Previous Month",
        //         percent: 30,
        //         color: series.get("colors").getIndex(1),
        //         subs: [{
        //             type: "Hydro",
        //             percent: 15
        //         }, {
        //             type: "Wind",
        //             percent: 10
        //         }, {
        //             type: "Other",
        //             percent: 5
        //         }]
        //     }];
        //     series.data.setAll(generateChartData());


        //     function generateChartData() {
        //         var chartData = [];
        //         for (var i = 0; i < types.length; i++) {
        //             if (i == selected) {
        //                 for (var x = 0; x < types[i].subs.length; x++) {
        //                     chartData.push({
        //                         type: types[i].subs[x].type,
        //                         percent: types[i].subs[x].percent,
        //                         color: types[i].color,
        //                         pulled: true,
        //                         sliceSettings: {
        //                             active: true
        //                         }
        //                     });
        //                 }
        //             } else {
        //                 chartData.push({
        //                     type: types[i].type,
        //                     percent: types[i].percent,
        //                     color: types[i].color,
        //                     id: i
        //                 });
        //             }
        //         }
        //         return chartData;
        //     }

        // }); // end am5.ready()
    </script>
    <script>
        am5.ready(function() {
            var root = am5.Root.new("chartdiv");

            root.setThemes([
                am5themes_Animated.new(root)
            ]);

            var chart = root.container.children.push(am5xy.XYChart.new(root, {
                panX: true,
                panY: true,
                wheelX: "panX",
                wheelY: "zoomX",
                pinchZoomX: true,
                paddingLeft: 0,
                paddingRight: 1
            }));

            var cursor = chart.set("cursor", am5xy.XYCursor.new(root, {}));
            cursor.lineY.set("visible", false);

            var xRenderer = am5xy.AxisRendererX.new(root, {
                minGridDistance: 30,
                minorGridEnabled: true
            });

            xRenderer.labels.template.setAll({
                rotation: -90,
                centerY: am5.p50,
                centerX: am5.p100,
                paddingRight: 15
            });

            xRenderer.grid.template.setAll({
                location: 1
            })

            var xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, {
                maxDeviation: 0.3,
                categoryField: "month",
                renderer: xRenderer,
                tooltip: am5.Tooltip.new(root, {})
            }));

            var yRenderer = am5xy.AxisRendererY.new(root, {
                strokeOpacity: 0.1
            })

            var yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
                maxDeviation: 0.3,
                renderer: yRenderer
            }));

            var series = chart.series.push(am5xy.ColumnSeries.new(root, {
                name: "Revenue",
                xAxis: xAxis,
                yAxis: yAxis,
                valueYField: "total",
                sequencedInterpolation: true,
                categoryXField: "month",
                tooltip: am5.Tooltip.new(root, {
                    labelText: "{valueY}"
                })
            }));

            series.columns.template.setAll({
                cornerRadiusTL: 5,
                cornerRadiusTR: 5,
                strokeOpacity: 0
            });
            series.columns.template.adapters.add("fill", function(fill, target) {
                return chart.get("colors").getIndex(series.columns.indexOf(target));
            });

            series.columns.template.adapters.add("stroke", function(stroke, target) {
                return chart.get("colors").getIndex(series.columns.indexOf(target));
            });

            // Dynamic data from controller
            var data = @json($chartData);

            xAxis.data.setAll(data);
            series.data.setAll(data);

            series.appear(1000);
            chart.appear(1000, 100);

        }); // end am5.ready()
    </script>

    @push('script')
        <script src="{{ asset('assets/js/widgets.bundle.js') }}"></script>
    @endpush
@endsection
