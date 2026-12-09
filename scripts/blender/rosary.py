"""
Altum Fidei — Rosario virtual (modelo 3D procedural para Blender).

Genera un rosario completo de cinco decenas, lo guarda como .blend y lo exporta a glTF
binario para la web (public/models/rosary.glb). Cada pieza se llama "rb_NN", donde NN es su
lugar en el orden de la oración; resources/js/rosary.js usa ese número para mostrar lo que
se reza en cada cuenta:

    rb_00  crucifijo                      (señal de la cruz y Credo)
    rb_01  cuenta grande                  (Padrenuestro)
    rb_02..rb_04  tres cuentas pequeñas   (Avemarías por la fe, la esperanza y la caridad)
    rb_05  cuenta grande                  (Gloria, primer misterio y Padrenuestro)
    rb_06  medalla central                (Salve y oración final)
    rb_07..rb_60  el círculo: cinco decenas de diez cuentas, separadas por cuatro cuentas grandes

Uso:
    blender --background --python scripts/blender/rosary.py -- [--render ruta.png]
"""

import math
import os
import sys

import bpy
from mathutils import Quaternion, Vector

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
GLB_PATH = os.path.join(ROOT, 'public', 'models', 'rosary.glb')
BLEND_PATH = os.path.join(ROOT, 'resources', 'models', 'rosary.blend')

SMALL_R = 0.105
LARGE_R = 0.15


# --------------------------------------------------------------------------- scene
def reset_scene():
    bpy.ops.wm.read_factory_settings(use_empty=True)
    scene = bpy.context.scene
    scene.unit_settings.system = 'METRIC'
    return scene


def material(name, color, metallic=0.0, roughness=0.3, coat=0.0, transmission=0.0, ior=1.5):
    mat = bpy.data.materials.new(name)
    mat.use_nodes = True
    bsdf = mat.node_tree.nodes.get('Principled BSDF')
    values = {
        'Base Color': (*color, 1.0),
        'Metallic': metallic,
        'Roughness': roughness,
        'IOR': ior,
        'Coat Weight': coat,
        'Clearcoat': coat,
        'Transmission Weight': transmission,
        'Transmission': transmission,
    }
    for key, value in values.items():
        if key in bsdf.inputs:
            bsdf.inputs[key].default_value = value
    return mat


def smooth(obj):
    for poly in obj.data.polygons:
        poly.use_smooth = True


def assign(obj, mat):
    obj.data.materials.clear()
    obj.data.materials.append(mat)


def sphere(name, location, radius, mat, segments=28, rings=14):
    bpy.ops.mesh.primitive_uv_sphere_add(segments=segments, ring_count=rings, radius=radius, location=location)
    obj = bpy.context.active_object
    obj.name = name
    smooth(obj)
    assign(obj, mat)
    return obj


def box(location, size, mat, bevel=0.02):
    bpy.ops.mesh.primitive_cube_add(location=location)
    obj = bpy.context.active_object
    obj.scale = (size[0] / 2, size[1] / 2, size[2] / 2)
    bpy.ops.object.transform_apply(scale=True)
    if bevel:
        mod = obj.modifiers.new('bevel', 'BEVEL')
        mod.width = bevel
        mod.segments = 3
        bpy.ops.object.modifier_apply(modifier=mod.name)
    smooth(obj)
    assign(obj, mat)
    return obj


def join(objects, name):
    bpy.ops.object.select_all(action='DESELECT')
    for obj in objects:
        obj.select_set(True)
    bpy.context.view_layer.objects.active = objects[0]
    bpy.ops.object.join()
    obj = bpy.context.active_object
    obj.name = name
    return obj


# --------------------------------------------------------------------------- path
def loop_curve(samples=4000, width=2.55, height=7.2, bottom=0.34):
    """A hanging loop: wide and round at the top, narrowing to a point at the medal."""
    points = []
    for i in range(samples + 1):
        t = 2 * math.pi * i / samples
        x = width * math.sin(t) * (0.55 + 0.45 * math.sin(t / 2) ** 0.8)
        z = bottom + height * (1 - math.cos(t)) / 2
        points.append(Vector((x, 0.0, z)))
    lengths = [0.0]
    for a, b in zip(points, points[1:]):
        lengths.append(lengths[-1] + (b - a).length)
    return points, lengths


def point_at(points, lengths, s):
    """Point at arc length s along the polyline."""
    lo, hi = 0, len(lengths) - 1
    while lo < hi - 1:
        mid = (lo + hi) // 2
        if lengths[mid] <= s:
            lo = mid
        else:
            hi = mid
    span = lengths[hi] - lengths[lo] or 1
    f = (s - lengths[lo]) / span
    return points[lo].lerp(points[hi], f)


def chain(points, link_len=0.075, name='chain', mat=None):
    """Alternating oval links following a polyline of anchor points."""
    links = []
    for a, b in zip(points, points[1:]):
        direction = b - a
        dist = direction.length
        if dist < 1e-4:
            continue
        count = max(1, int(dist / link_len))
        for i in range(count):
            c = a.lerp(b, (i + 0.5) / count)
            bpy.ops.mesh.primitive_torus_add(major_radius=0.03, minor_radius=0.0085, major_segments=12, minor_segments=6, location=c)
            link = bpy.context.active_object
            link.scale.x = 1.45
            quat = direction.to_track_quat('X', 'Z')
            link.rotation_mode = 'QUATERNION'
            link.rotation_quaternion = quat
            if len(links) % 2:
                link.rotation_quaternion = quat @ Quaternion((1, 0, 0), math.pi / 2)
            links.append(link)
    obj = join(links, name)
    bpy.ops.object.transform_apply(location=False, rotation=True, scale=True)
    smooth(obj)
    assign(obj, mat)
    return obj


# --------------------------------------------------------------------------- pieces
def crucifix(top_z, wood, gold):
    """Rose-gold cross with yellow-gold tips and a stylised corpus; hangs from top_z."""
    parts = []
    length, arm, thick, depth = 1.55, 0.95, 0.13, 0.08
    cz = top_z - length / 2
    cross_z = top_z - 0.42
    parts.append(box((0, 0, cz), (thick, depth, length), wood))
    parts.append(box((0, 0, cross_z), (arm, depth, thick), wood))
    # Gilded tips
    for loc in [(0, 0, top_z - 0.02), (0, 0, top_z - length + 0.02), (-arm / 2 + 0.02, 0, cross_z), (arm / 2 - 0.02, 0, cross_z)]:
        parts.append(box(loc, (thick + 0.04, depth + 0.03, 0.06) if loc[0] == 0 else (0.06, depth + 0.03, thick + 0.04), gold, 0.015))
    # Bail ring
    bpy.ops.mesh.primitive_torus_add(major_radius=0.055, minor_radius=0.014, location=(0, 0, top_z + 0.05), rotation=(math.pi / 2, 0, 0))
    ring = bpy.context.active_object
    smooth(ring)
    assign(ring, gold)
    parts.append(ring)
    # INRI plaque
    parts.append(box((0, -0.05, top_z - 0.16), (0.2, 0.02, 0.09), gold, 0.008))
    # Corpus (stylised)
    fy = -0.075
    head = sphere('head', (0, fy, cross_z + 0.07), 0.055, gold, 24, 12)
    parts.append(head)
    halo_z = cross_z + 0.08
    bpy.ops.mesh.primitive_torus_add(major_radius=0.07, minor_radius=0.006, location=(0, fy + 0.012, halo_z), rotation=(math.pi / 2, 0, 0))
    halo = bpy.context.active_object
    assign(halo, gold)
    parts.append(halo)
    torso = sphere('torso', (0, fy, cross_z - 0.13), 0.1, gold, 24, 12)
    torso.scale = (0.62, 0.45, 1.45)
    bpy.ops.object.transform_apply(scale=True)
    parts.append(torso)
    for side in (-1, 1):
        bpy.ops.mesh.primitive_cylinder_add(radius=0.022, depth=0.4, location=(side * 0.2, fy, cross_z + 0.01), rotation=(0, math.pi / 2 - side * 0.18, 0))
        armobj = bpy.context.active_object
        smooth(armobj)
        assign(armobj, gold)
        parts.append(armobj)
        bpy.ops.mesh.primitive_cylinder_add(radius=0.027, depth=0.46, location=(side * 0.025, fy, cross_z - 0.47), rotation=(0, side * 0.06, 0))
        leg = bpy.context.active_object
        smooth(leg)
        assign(leg, gold)
        parts.append(leg)
    # Loincloth
    parts.append(box((0, fy, cross_z - 0.29), (0.13, 0.06, 0.07), gold, 0.02))
    # Footrest
    parts.append(box((0, fy + 0.02, cross_z - 0.72), (0.12, 0.05, 0.025), gold, 0.008))
    return join(parts, 'rb_00')


def medal(location, silver, gold):
    """Oval centre medal with raised rim, a cross and the Marian M."""
    parts = []
    x, y, z = location
    bpy.ops.mesh.primitive_cylinder_add(vertices=64, radius=0.3, depth=0.05, location=location, rotation=(math.pi / 2, 0, 0))
    disc = bpy.context.active_object
    disc.scale = (0.8, 1.0, 1.0)
    bpy.ops.object.transform_apply(scale=True, rotation=True)
    mod = disc.modifiers.new('bevel', 'BEVEL')
    mod.width = 0.012
    mod.segments = 3
    bpy.ops.object.modifier_apply(modifier=mod.name)
    smooth(disc)
    assign(disc, silver)
    parts.append(disc)
    bpy.ops.mesh.primitive_torus_add(major_radius=0.295, minor_radius=0.016, major_segments=64, minor_segments=8, location=(x, y - 0.026, z), rotation=(math.pi / 2, 0, 0))
    rim = bpy.context.active_object
    rim.scale = (0.8, 1.0, 1.0)
    bpy.ops.object.transform_apply(scale=True, rotation=True)
    smooth(rim)
    assign(rim, gold)
    parts.append(rim)
    # Small cross above the M
    parts.append(box((x, y - 0.03, z + 0.1), (0.026, 0.02, 0.16), gold, 0.004))
    parts.append(box((x, y - 0.03, z + 0.13), (0.1, 0.02, 0.026), gold, 0.004))
    # The Marian M, as an extruded letter
    bpy.ops.object.text_add(location=(x, y - 0.03, z - 0.07), rotation=(math.pi / 2, 0, 0))
    text = bpy.context.active_object
    text.data.body = 'M'
    text.data.align_x = 'CENTER'
    text.data.align_y = 'CENTER'
    text.data.size = 0.21
    text.data.extrude = 0.008
    bpy.ops.object.convert(target='MESH')
    assign(text, gold)
    parts.append(text)
    obj = join(parts, 'rb_06')
    return obj


# --------------------------------------------------------------------------- build
def build():
    scene = reset_scene()

    # Oro amarillo para las cuentas grandes, la cadena y los relieves; oro rosa para las
    # cuentas del Avemaría, la cruz y el fondo de la medalla.
    gold = material('Oro amarillo', (1.0, 0.766, 0.336), metallic=1.0, roughness=0.18)
    rose = material('Oro rosa', (0.93, 0.58, 0.5), metallic=1.0, roughness=0.16)
    rose_satin = material('Oro rosa satinado', (0.9, 0.55, 0.47), metallic=1.0, roughness=0.32)

    beads = {}

    # ---- Medal (centre piece)
    medal_z = 0.0
    beads[6] = medal((0, 0, medal_z), rose_satin, gold)
    loop_bottom = medal_z + 0.33

    # ---- Pendant (from the medal down to the crucifix)
    pendant = [
        (5, LARGE_R, medal_z - 0.68),
        (4, SMALL_R, medal_z - 1.05),
        (3, SMALL_R, medal_z - 1.33),
        (2, SMALL_R, medal_z - 1.61),
        (1, LARGE_R, medal_z - 2.07),
    ]
    for index, radius, z in pendant:
        beads[index] = sphere(f'rb_{index:02d}', (0, 0, z), radius, gold if radius == LARGE_R else rose)
    cross_top = medal_z - 2.55
    beads[0] = crucifix(cross_top, rose_satin, gold)

    # ---- Loop: five decades with four large beads between them
    points, lengths = loop_curve(bottom=loop_bottom)
    total = lengths[-1]
    steps = []  # (index, radius, arc units from the start)
    units = 1.9
    index = 7
    for decade in range(5):
        for bead in range(10):
            steps.append((index, SMALL_R, units))
            index += 1
            units += 1.0
        units -= 1.0
        if decade < 4:
            units += 1.65
            steps.append((index, LARGE_R, units))
            index += 1
            units += 1.65
    units += 1.9
    scale = total / units
    loop_anchors = [point_at(points, lengths, 0.0)]
    for idx, radius, u in steps:
        loc = point_at(points, lengths, u * scale)
        beads[idx] = sphere(f'rb_{idx:02d}', loc, radius, gold if radius == LARGE_R else rose)
        loop_anchors.append(loc)
    loop_anchors.append(point_at(points, lengths, total))

    # ---- Chains: dense anchor points along the loop, and down the pendant
    dense = [point_at(points, lengths, s) for s in [total * i / 600 for i in range(601)]]
    chain(dense, name='chain_loop', mat=gold)
    pendant_points = [Vector((0, 0, medal_z - 0.31))] + [Vector((0, 0, z)) for _, _, z in pendant] + [Vector((0, 0, cross_top + 0.1))]
    chain(pendant_points, name='chain_pendant', mat=gold)

    # Every bead "threaded": tiny gold caps hide the chain entering a bead.
    return scene, beads


def light_and_camera(scene):
    bpy.ops.object.light_add(type='AREA', location=(3, -6, 6))
    key = bpy.context.active_object
    key.data.energy = 900
    key.data.size = 5
    key.rotation_euler = (math.radians(55), 0, math.radians(25))
    bpy.ops.object.light_add(type='AREA', location=(-4, -4, 1))
    fill = bpy.context.active_object
    fill.data.energy = 300
    fill.data.size = 6
    fill.rotation_euler = (math.radians(80), 0, math.radians(-45))
    bpy.ops.object.camera_add(location=(0, -19.5, 1.6), rotation=(math.radians(90), 0, 0))
    scene.camera = bpy.context.active_object
    scene.camera.data.lens = 50
    world = bpy.data.worlds.new('World')
    world.use_nodes = True
    world.node_tree.nodes['Background'].inputs[0].default_value = (0.2, 0.18, 0.16, 1)
    world.node_tree.nodes['Background'].inputs[1].default_value = 0.6
    scene.world = world


def export(scene):
    os.makedirs(os.path.dirname(GLB_PATH), exist_ok=True)
    os.makedirs(os.path.dirname(BLEND_PATH), exist_ok=True)
    bpy.ops.object.select_all(action='DESELECT')
    for obj in scene.objects:
        if obj.type == 'MESH':
            obj.select_set(True)
    bpy.ops.export_scene.gltf(
        filepath=GLB_PATH,
        export_format='GLB',
        use_selection=True,
        export_yup=True,
        export_apply=True,
        export_extras=False,
    )
    bpy.ops.wm.save_as_mainfile(filepath=BLEND_PATH)


def render(scene, path):
    scene.render.engine = 'CYCLES'
    scene.cycles.samples = 96
    scene.render.resolution_x = 900
    scene.render.resolution_y = 1400
    scene.render.filepath = path
    bpy.ops.render.render(write_still=True)


if __name__ == '__main__':
    argv = sys.argv[sys.argv.index('--') + 1:] if '--' in sys.argv else []
    scene, _ = build()
    light_and_camera(scene)
    export(scene)
    if '--render' in argv:
        render(scene, os.path.abspath(argv[argv.index('--render') + 1]))
    print('Rosary exported to', GLB_PATH)
