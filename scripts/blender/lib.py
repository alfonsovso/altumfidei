"""
Shared helpers for the Altum Fidei Blender scripts (sign of the cross, Holy Mass).

The scripts run headless:  blender --background --factory-startup --python scripts/blender/<name>.py
"""

import json
import math
import os

import bpy
from mathutils import Matrix, Quaternion, Vector

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
MODELS = os.path.join(ROOT, 'public', 'models')
SOURCES = os.path.join(ROOT, 'resources', 'models')


def reset_scene(fps=30):
    bpy.ops.wm.read_factory_settings(use_empty=True)
    scene = bpy.context.scene
    scene.render.fps = fps
    return scene


def material(name, color, metallic=0.0, roughness=0.5, coat=0.0, emission=None, emission_strength=0.0):
    mat = bpy.data.materials.new(name)
    mat.use_nodes = True
    bsdf = mat.node_tree.nodes.get('Principled BSDF')
    values = {
        'Base Color': (*color, 1.0),
        'Metallic': metallic,
        'Roughness': roughness,
        'Coat Weight': coat,
    }
    if emission:
        values['Emission Color'] = (*emission, 1.0)
        values['Emission Strength'] = emission_strength
    for key, value in values.items():
        if key in bsdf.inputs:
            bsdf.inputs[key].default_value = value
    return mat


def smooth(obj):
    for poly in obj.data.polygons:
        poly.use_smooth = True
    return obj


def assign(obj, mat):
    obj.data.materials.clear()
    obj.data.materials.append(mat)
    return obj


def active():
    return bpy.context.active_object


def box(location, size, mat, bevel=0.0, name=None):
    bpy.ops.mesh.primitive_cube_add(location=location)
    obj = active()
    obj.scale = (size[0] / 2, size[1] / 2, size[2] / 2)
    bpy.ops.object.transform_apply(scale=True)
    if bevel:
        mod = obj.modifiers.new('bevel', 'BEVEL')
        mod.width = bevel
        mod.segments = 2
        bpy.ops.object.modifier_apply(modifier=mod.name)
    if name:
        obj.name = name
    return assign(obj, mat)


def sphere(location, radius, mat, scale=(1, 1, 1), segments=24, rings=12, name=None):
    bpy.ops.mesh.primitive_uv_sphere_add(segments=segments, ring_count=rings, radius=radius, location=location)
    obj = active()
    obj.scale = scale
    bpy.ops.object.transform_apply(scale=True)
    if name:
        obj.name = name
    return assign(smooth(obj), mat)


def cylinder(location, radius, depth, mat, vertices=24, radius_top=None, rotation=(0, 0, 0), name=None):
    if radius_top is None:
        bpy.ops.mesh.primitive_cylinder_add(vertices=vertices, radius=radius, depth=depth, location=location, rotation=rotation)
    else:
        bpy.ops.mesh.primitive_cone_add(vertices=vertices, radius1=radius, radius2=radius_top, depth=depth, location=location, rotation=rotation)
    obj = active()
    if name:
        obj.name = name
    return assign(smooth(obj), mat)


def between(a, b, radius, mat, vertices=16):
    """A cylinder from point a to point b."""
    a, b = Vector(a), Vector(b)
    direction = b - a
    obj = cylinder((a + b) / 2, radius, direction.length, mat, vertices)
    obj.rotation_mode = 'QUATERNION'
    obj.rotation_quaternion = direction.to_track_quat('Z', 'Y')
    bpy.ops.object.transform_apply(rotation=True)
    return obj


def join(objects, name):
    bpy.ops.object.select_all(action='DESELECT')
    for obj in objects:
        obj.select_set(True)
    bpy.context.view_layer.objects.active = objects[0]
    if len(objects) > 1:
        bpy.ops.object.join()
    obj = active()
    obj.name = name
    return obj


def set_origin(obj, point):
    """Move an object's origin to a world point without moving its geometry."""
    point = Vector(point)
    offset = obj.matrix_world.inverted() @ point
    obj.data.transform(Matrix.Translation(-offset))
    obj.location = obj.matrix_world @ offset
    return obj


def ease(t):
    t = max(0.0, min(1.0, t))
    return t * t * (3 - 2 * t)


def key_transform(obj, frame, location=None, rotation=None, scale=None):
    if location is not None:
        obj.location = location
        obj.keyframe_insert('location', frame=frame)
    if rotation is not None:
        if isinstance(rotation, Quaternion):
            obj.rotation_mode = 'QUATERNION'
            obj.rotation_quaternion = rotation
            obj.keyframe_insert('rotation_quaternion', frame=frame)
        else:
            obj.rotation_mode = 'XYZ'
            obj.rotation_euler = rotation
            obj.keyframe_insert('rotation_euler', frame=frame)
    if scale is not None:
        obj.scale = scale
        obj.keyframe_insert('scale', frame=frame)


def export_glb(scene, filename, last_frame, **extra):
    os.makedirs(MODELS, exist_ok=True)
    os.makedirs(SOURCES, exist_ok=True)
    scene.frame_start = 0
    scene.frame_end = last_frame
    bpy.ops.object.select_all(action='DESELECT')
    options = dict(
        filepath=os.path.join(MODELS, filename + '.glb'),
        export_format='GLB',
        export_yup=True,
        export_apply=True,
        export_animations=True,
        export_force_sampling=True,
        export_frame_range=True,
        **extra,
    )
    try:
        bpy.ops.export_scene.gltf(export_animation_mode='SCENE', **options)
    except TypeError:
        bpy.ops.export_scene.gltf(**options)
    source = os.path.join(SOURCES, filename + '.blend')
    if os.path.exists(source):
        os.remove(source)  # no .blend1 backups next to it
    bpy.ops.wm.save_as_mainfile(filepath=source)


def write_json(filename, data):
    with open(os.path.join(MODELS, filename + '.json'), 'w', encoding='utf-8') as handle:
        json.dump(data, handle, ensure_ascii=False, indent=1)


def render_preview(scene, path, camera_location, target, size=(900, 900), lens=50, frame=None):
    cam_data = bpy.data.cameras.new('preview')
    cam_data.lens = lens
    cam = bpy.data.objects.new('preview_camera', cam_data)
    scene.collection.objects.link(cam)
    cam.location = camera_location
    direction = Vector(target) - Vector(camera_location)
    cam.rotation_euler = direction.to_track_quat('-Z', 'Y').to_euler()
    scene.camera = cam
    if frame is not None:
        scene.frame_set(frame)
    scene.render.engine = 'BLENDER_EEVEE' if 'BLENDER_EEVEE' in [e.identifier for e in bpy.types.RenderSettings.bl_rna.properties['engine'].enum_items] else 'BLENDER_EEVEE_NEXT'
    scene.render.resolution_x, scene.render.resolution_y = size
    scene.render.filepath = path
    bpy.ops.render.render(write_still=True)
    bpy.data.objects.remove(cam)


def add_preview_lights(scene, center=(0, 0, 1)):
    cx, cy, cz = center
    for loc, energy, size in [((cx + 3, cy - 5, cz + 5), 1200, 6), ((cx - 4, cy - 3, cz + 2), 500, 6), ((cx, cy + 5, cz + 4), 400, 5)]:
        bpy.ops.object.light_add(type='AREA', location=loc)
        light = active()
        light.data.energy = energy
        light.data.size = size
        light.rotation_euler = (Vector(center) - Vector(loc)).to_track_quat('-Z', 'Y').to_euler()
        light.name = 'preview_light'
    world = bpy.data.worlds.new('World')
    world.use_nodes = True
    world.node_tree.nodes['Background'].inputs[0].default_value = (0.08, 0.1, 0.16, 1)
    world.node_tree.nodes['Background'].inputs[1].default_value = 0.8
    scene.world = world


def remove_preview_lights():
    for obj in list(bpy.data.objects):
        if obj.name.startswith('preview_light'):
            bpy.data.objects.remove(obj)


__all__ = [name for name in dir() if not name.startswith('_')] + ['math', 'Vector', 'Quaternion', 'Matrix']
