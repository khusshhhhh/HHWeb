<?php
/* =========================================================
   Hills & Harbour — client selection options
   Edit this file to add, remove or rename categories and options.
   key      : short id (letters, numbers, dashes)
   multi    : true lets the client tick more than one option
   info     : short helper line shown under the heading
   options  : [option-key => [label, description, visual]]
   visual   : a CSS colour (#hex) for a swatch, or a pattern name:
              timber steel glass glass2 brick block stone render clad
              tile600 tile1200 hybrid herring yes no plain
   Photos   : drop a photo at assets/img/selections/<category>-<option>.jpg
              (or .png / .webp) and it replaces the drawn visual.
   ========================================================= */

return [

  // ---------------- Structure & exterior ----------------
  ['group' => 'Structure & exterior'],

  ['key' => 'framing', 'title' => 'Framing', 'options' => [
    'timber' => ['Timber frame', 'Treated pine frame and trusses. The proven, cost-effective standard.', 'timber'],
    'steel'  => ['Steel frame', 'Light-gauge steel. Termite proof, straight and dimensionally stable.', 'steel'],
  ]],

  ['key' => 'ceiling', 'title' => 'Ceiling height', 'options' => [
    '2440' => ['2440 mm', 'Standard ceiling height.', 'plain'],
    '2550' => ['2550 mm', 'A little more air in every room.', 'plain'],
    '2700' => ['2700 mm', 'Popular upgrade for a more open feel.', 'plain'],
    '3000' => ['3000 mm or raked', 'Statement living areas.', 'plain'],
  ]],

  ['key' => 'windows', 'title' => 'Window glazing', 'options' => [
    'single' => ['Single glazed', 'Standard aluminium windows with single glass.', 'glass'],
    'double' => ['Double glazed', 'Better thermal and acoustic performance year round.', 'glass2'],
  ]],

  ['key' => 'window-colour', 'title' => 'Window frame colour', 'options' => [
    'monument' => ['Monument', 'Dark charcoal.', '#323233'],
    'black'    => ['Matt black', '', '#141414'],
    'woodland' => ['Woodland Grey', '', '#4b4c46'],
    'surfmist' => ['Surfmist', 'Soft off-white.', '#e4e2d5'],
    'white'    => ['White', '', '#f7f7f5'],
  ]],

  ['key' => 'roof', 'title' => 'Roof material', 'options' => [
    'colorbond' => ['Colorbond metal', 'Clean modern lines, light weight.', 'steel'],
    'concrete'  => ['Concrete tiles', 'Traditional look, good acoustic mass.', 'tile600'],
    'terracotta'=> ['Terracotta tiles', 'Premium, colour-fast clay tiles.', '#a8573a'],
  ]],

  ['key' => 'roof-colour', 'title' => 'Roof colour', 'options' => [
    'monument' => ['Monument', '', '#323233'],
    'basalt'   => ['Basalt', '', '#6d6c6e'],
    'woodland' => ['Woodland Grey', '', '#4b4c46'],
    'shale'    => ['Shale Grey', '', '#bdbfba'],
    'surfmist' => ['Surfmist', '', '#e4e2d5'],
    'dune'     => ['Dune', '', '#b1ada3'],
    'custom'   => ['Other colour', 'Tell us in the note.', 'plain'],
  ]],

  ['key' => 'roof-blanket', 'title' => 'Roof blanket (sarking)', 'info' => 'An insulated foil blanket under the roof sheets. Cuts heat gain and condensation.', 'options' => [
    'yes' => ['Yes', 'Add a roof blanket.', 'yes'],
    'no'  => ['No', 'Not required.', 'no'],
  ]],

  ['key' => 'whirlybird', 'title' => 'Whirlybird roof vent', 'options' => [
    'yes' => ['Yes', 'Vents hot air out of the roof space.', 'yes'],
    'no'  => ['No', 'Not required.', 'no'],
  ]],

  ['key' => 'gutters', 'title' => 'Gutters & fascia', 'options' => [
    'quad'    => ['Quad gutter', 'Classic profile with fascia.', 'plain'],
    'square'  => ['Square-line gutter', 'Crisp, modern edge.', 'plain'],
    'fascia'  => ['Fascia-gutter', 'Slim one-piece look, minimal.', 'plain'],
    'boxed'   => ['Hidden / box gutter', 'Parapet look where the design suits.', 'plain'],
  ]],

  ['key' => 'outside-paint', 'title' => 'Outside paint', 'options' => [
    'white'  => ['White', 'Our standard exterior white.', '#f4f3ef'],
    'custom' => ['Custom paint', 'Your own colour scheme. Add colour names or codes in the note.', 'render'],
  ]],

  ['key' => 'elevation', 'title' => 'Elevation feature', 'multi' => true, 'info' => 'Tick one or more.', 'options' => [
    'plan'     => ['As shown on plans', 'Keep the feature drawn on your plans.', 'plain'],
    'brick'    => ['Face brick', 'Feature brick panel or full brick.', 'brick'],
    'block'    => ['Concrete blocks', 'Honed or split-face blocks.', 'block'],
    'stone'    => ['Natural stone', 'Stacked stone or stone cladding.', 'stone'],
    'render'   => ['Bagged / rendered finish', 'Smooth or textured render.', 'render'],
    'cladding' => ['Cladding', 'Weatherboard, Linea or timber-look cladding.', 'clad'],
  ]],

  ['key' => 'front-door', 'title' => 'Front entry door', 'options' => [
    'standard' => ['Standard entry door', 'As per plans.', 'plain'],
    'wide'     => ['Wide feature door', '1020 or 1200 mm statement door.', 'timber'],
    'pivot'    => ['Pivot door', 'Oversized door on a centre pivot.', 'timber'],
    'glazed'   => ['Glazed / sidelight', 'Door with glass panel or sidelights.', 'glass'],
  ]],

  ['key' => 'garage-door', 'title' => 'Garage door', 'options' => [
    'plan'   => ['As per plans', 'Standard sectional door with motor.', 'clad'],
    'custom' => ['Custom garage door', 'Timber-look, slimline, glass or tilt door. Describe it in the note.', 'timber'],
  ]],

  // ---------------- Insulation & services ----------------
  ['group' => 'Insulation & services'],

  ['key' => 'internal-insulation', 'title' => 'Internal wall insulation', 'info' => 'Every home we build includes insulation in all external walls and the ceiling. Insulating internal walls as well is a premium upgrade: it quietens bedrooms, bathrooms and media rooms, and helps zoned heating and cooling hold its temperature.', 'options' => [
    'no'  => ['External walls only', 'Our standard. Thermal insulation to all external walls and ceiling.', 'no'],
    'yes' => ['Add internal walls', 'Premium upgrade for comfort and sound between rooms.', 'yes'],
  ]],

  ['key' => 'heating', 'title' => 'Heating & cooling', 'options' => [
    'split'   => ['Split systems', 'Wall units in living and main bedroom.', 'plain'],
    'ducted'  => ['Ducted reverse cycle', 'Whole-home ducted system.', 'plain'],
    'zoned'   => ['Ducted with zones', 'Control each zone separately.', 'plain'],
    'none'    => ['Not required', '', 'no'],
  ]],

  ['key' => 'hot-water', 'title' => 'Hot water', 'options' => [
    'gas'      => ['Gas instantaneous', 'Continuous flow, endless hot water.', 'plain'],
    'electric' => ['Electric storage', '', 'plain'],
    'heatpump' => ['Heat pump', 'Very efficient electric option.', 'plain'],
    'solar'    => ['Solar hot water', '', 'plain'],
  ]],

  ['key' => 'solar', 'title' => 'Solar power', 'options' => [
    'none'    => ['Not required', '', 'no'],
    '6'       => ['6.6 kW system', 'Suits most homes.', 'glass'],
    '10'      => ['10 kW + system', 'For larger homes or EV charging.', 'glass'],
    'battery' => ['Solar + battery', 'Store power for the evening.', 'glass2'],
  ]],

  ['key' => 'rainwater', 'title' => 'Rainwater tank', 'options' => [
    'yes' => ['Yes', 'Tank plumbed to toilets / laundry or garden.', 'yes'],
    'no'  => ['No', 'Only as council requires.', 'no'],
  ]],

  // ---------------- Electrical & lighting ----------------
  ['group' => 'Electrical & lighting'],

  ['key' => 'downlights', 'title' => 'Downlights', 'options' => [
    'normal'  => ['Normal LED downlights', 'Single colour temperature.', '#fff4d6'],
    'tri'     => ['Tri-colour downlights', 'Switch between warm, neutral and cool white.', 'tri'],
  ]],

  ['key' => 'electrical', 'title' => 'Lights & electrical fixtures', 'options' => [
    'normal' => ['Normal requirements', 'Standard light and power layout.', 'plain'],
    'high'   => ['High requirements', 'Pendants, feature lighting, LED strips, extra points. Detail them in the note.', 'tri'],
  ]],

  ['key' => 'electrical-extras', 'title' => 'Electrical extras', 'multi' => true, 'info' => 'Tick anything you would like.', 'options' => [
    'usb'      => ['USB power points', '', 'plain'],
    'data'     => ['Data / network points', '', 'plain'],
    'tv'       => ['TV points & wall mounts', '', 'plain'],
    'ev'       => ['EV charger ready', '', 'plain'],
    'smart'    => ['Smart home / automation', '', 'plain'],
    'alarm'    => ['Alarm system', '', 'plain'],
    'cctv'     => ['CCTV cameras', '', 'plain'],
    'doorbell' => ['Video doorbell', '', 'plain'],
    'external' => ['External / garden lights', '', 'plain'],
  ]],

  // ---------------- Interior ----------------
  ['group' => 'Interior'],

  ['key' => 'internal-doors', 'title' => 'Internal doors', 'options' => [
    'hollow' => ['Hollow core', 'Light, standard internal doors.', 'plain'],
    'solid'  => ['Solid core', 'Heavier feel, better sound control.', 'timber'],
  ]],

  ['key' => 'door-height', 'title' => 'Internal door height', 'options' => [
    '2040' => ['2040 mm', 'Standard height.', 'plain'],
    '2340' => ['2340 mm', 'Taller doors, pair well with high ceilings.', 'plain'],
  ]],

  ['key' => 'cornice', 'title' => 'Cornice', 'options' => [
    'cove'      => ['Cove cornice', 'Standard curved profile.', 'plain'],
    'square'    => ['Square set', 'Clean, sharp ceiling line.', 'plain'],
    'shadow'    => ['Shadowline', 'Recessed shadow gap, very modern.', 'plain'],
  ]],

  ['key' => 'skirting', 'title' => 'Skirting & architraves', 'options' => [
    '67'     => ['67 mm standard', '', 'plain'],
    '90'     => ['90 mm', '', 'plain'],
    '135'    => ['135 mm tall', '', 'plain'],
    'shadow' => ['Shadowline / no skirting', '', 'plain'],
  ]],

  ['key' => 'flooring', 'title' => 'Main floor flooring', 'options' => [
    'hybrid'    => ['Hybrid 8 mm', 'Warm, waterproof timber-look planks.', 'hybrid'],
    'tile1200'  => ['1200 × 600 tiles', 'Large format, fewer grout lines.', 'tile1200'],
    'tile600'   => ['600 × 600 tiles', 'Classic square tile.', 'tile600'],
    'herring'   => ['Hybrid 8 mm herringbone', 'Hybrid laid in a herringbone pattern.', 'herring'],
  ]],

  ['key' => 'bedroom-floor', 'title' => 'Bedroom flooring', 'options' => [
    'carpet' => ['Carpet', 'Soft underfoot in bedrooms.', '#bdb6aa'],
    'same'   => ['Same as main floor', 'One floor finish throughout.', 'hybrid'],
  ]],

  ['key' => 'wet-tiles', 'title' => 'Wet area wall tiling', 'options' => [
    'standard' => ['Standard height', 'Tiled skirting and shower recess.', 'tile600'],
    'full'     => ['Floor to ceiling', 'Full height tiles in bathrooms and ensuite.', 'tile1200'],
    'feature'  => ['Feature wall / niche', 'Feature tile wall and shower niche.', 'herring'],
  ]],

  ['key' => 'tapware', 'title' => 'Tapware, hardware & handles', 'options' => [
    'black'    => ['Matt black', '', '#151515'],
    'gold'     => ['Brushed gold', '', 'linear-gradient(135deg,#c9a45c,#e6cc8e,#b48a3e)'],
    'nickel'   => ['Brushed nickel', '', 'linear-gradient(135deg,#a9a49b,#d3cfc7,#8f8a82)'],
    'brass'    => ['Satin brass', '', 'linear-gradient(135deg,#b7975a,#d7bd85,#9c7d45)'],
    'silver'   => ['Brushed silver / chrome', '', 'linear-gradient(135deg,#b8bcc0,#eceef0,#9aa0a6)'],
  ]],

  ['key' => 'shower-screen', 'title' => 'Shower screens', 'options' => [
    'semi'      => ['Semi-frameless', 'Standard.', 'glass'],
    'frameless' => ['Frameless', 'Clear 10 mm glass, minimal hardware.', 'glass2'],
    'walkin'    => ['Walk-in panel', 'Fixed panel, no door.', 'glass2'],
  ]],

  ['key' => 'toilet', 'title' => 'Toilet suites', 'options' => [
    'close'  => ['Close-coupled', 'Standard.', 'plain'],
    'btw'    => ['Back to wall', 'Hidden pipework, easy to clean.', 'plain'],
    'hung'   => ['Wall-hung', 'In-wall cistern, floating look.', 'plain'],
  ]],

  ['key' => 'wardrobes', 'title' => 'Wardrobes', 'options' => [
    'standard' => ['Shelf & rail', 'Standard fit-out.', 'plain'],
    'drawers'  => ['Built-in drawers', 'Shelving with drawer units.', 'timber'],
    'walkin'   => ['Custom walk-in fit-out', 'Fully designed robe joinery.', 'timber'],
  ]],

  // ---------------- Kitchen ----------------
  ['group' => 'Kitchen & joinery'],

  ['key' => 'appliances', 'title' => 'Appliance brand', 'info' => 'Cooktop, oven, microwave, rangehood and dishwasher.', 'options' => [
    'bosch'        => ['Bosch', '', 'steel'],
    'euro'         => ['Euro Appliances', '', 'steel'],
    'westinghouse' => ['Westinghouse', '', 'steel'],
    'smeg'         => ['Smeg', '', 'steel'],
    'fisher'       => ['Fisher & Paykel', '', 'steel'],
    'miele'        => ['Miele', '', 'steel'],
    'other'        => ['Other brand', 'Tell us which in the note.', 'plain'],
  ]],

  ['key' => 'cooktop', 'title' => 'Cooktop type', 'options' => [
    'gas'       => ['Gas', '', 'plain'],
    'induction' => ['Induction', 'Fast, safe, easy to clean.', '#1d1d1f'],
    'ceramic'   => ['Ceramic electric', '', '#2a2a2c'],
  ]],

  ['key' => 'joinery', 'title' => 'Joinery & cabinets', 'options' => [
    'standard' => ['Standard', 'Quality standard layouts and finishes.', 'plain'],
    'custom'   => ['High customisation', 'Butler\'s pantry, overheads to ceiling, integrated fridge, feature joinery.', 'timber'],
  ]],

  ['key' => 'panels', 'title' => 'Panel materials', 'options' => [
    'wood'   => ['Wooden / timber look', 'Woodgrain laminate or veneer.', 'timber'],
    'colour' => ['Custom colours', 'Laminate or 2-pac in your colours. Add them in the note.', '#d9d4ca'],
    'mix'    => ['Combination', 'Timber look with colour panels.', 'hybrid'],
  ]],

  ['key' => 'handles', 'title' => 'Cabinet opening', 'options' => [
    'handles' => ['Handles', 'Matched to your hardware colour.', 'plain'],
    'push'    => ['Push to open', 'Handleless, clean fronts.', 'plain'],
    'finger'  => ['Finger pull / shadowline', 'Routed edge, no handles.', 'plain'],
  ]],

  ['key' => 'benchtop', 'title' => 'Benchtop stone', 'options' => [
    '20'    => ['20 mm', 'Slim, modern edge.', 'stone'],
    '40'    => ['40 mm', 'Classic mitred edge.', 'stone'],
    '60'    => ['60 mm', 'Chunky statement edge.', 'stone'],
    'combo' => ['Combination', 'For example 60 mm island, 20 mm back bench.', 'stone'],
    'other' => ['Other', 'Waterfall ends, porcelain, natural stone. Add it in the note.', 'plain'],
  ]],

  ['key' => 'splashback', 'title' => 'Kitchen splashback', 'options' => [
    'stone' => ['Stone to match bench', '', 'stone'],
    'tile'  => ['Tiles', 'Subway, finger or feature tile.', 'tile600'],
    'glass' => ['Glass', 'Coloured or mirror glass.', 'glass2'],
  ]],

  ['key' => 'sink', 'title' => 'Kitchen sink', 'options' => [
    'single'  => ['Single undermount', '', 'steel'],
    'double'  => ['Double undermount', '', 'steel'],
    'butler'  => ['Butler / farmhouse sink', '', '#eeeeea'],
  ]],

  // ---------------- Outside ----------------
  ['group' => 'Outside works'],

  ['key' => 'concrete', 'title' => 'Perimeter concreting', 'options' => [
    'exposed' => ['All exposed aggregate', '', 'block'],
    'plain'   => ['All plain', '', '#c8c6c0'],
    'mix'     => ['Driveway exposed, walkway plain', '', 'stone'],
    'other'   => ['Other', 'Coloured, paved or stencilled. Add it in the note.', 'plain'],
  ]],

  ['key' => 'outdoor', 'title' => 'Alfresco & outdoor', 'multi' => true, 'info' => 'Tick anything you would like.', 'options' => [
    'alfresco'  => ['Alfresco ceiling lining', '', 'clad'],
    'kitchen'   => ['Outdoor kitchen', '', 'stone'],
    'fan'       => ['Ceiling fans', '', 'plain'],
    'fencing'   => ['Fencing & gates', '', 'clad'],
    'landscape' => ['Landscaping', '', '#6f8a5a'],
    'letterbox' => ['Letterbox & clothesline', '', 'plain'],
  ]],
];
