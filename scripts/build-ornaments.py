"""
Builds the home page ornaments from the pieces of the hero animation, so they are drawn and move
exactly like the professor's lab. Reads public/animations/professor.lottie and writes
public/animations/lab-*.lottie. Run again when the hero scene changes:

    python3 scripts/build-ornaments.py

The groups are picked by their position in the "scene" layer (the first is drawn on top).
"""
import copy
import json
import zipfile
from pathlib import Path

folder = Path(__file__).resolve().parent.parent / 'public' / 'animations'

with zipfile.ZipFile(folder / 'professor.lottie') as source:
    hero = json.loads(source.read('a/animation.json'))
    manifest = json.loads(source.read('manifest.json'))

scene = next(layer for layer in hero['layers'] if layer['nm'] == 'scene')
groups = scene['shapes']


def still(value):
    return {'a': 0, 'k': value}


def pick(*indexes):
    return [copy.deepcopy(groups[i]) for i in indexes]


def named(*prefixes):
    return [copy.deepcopy(g) for g in groups if str(g.get('nm', '')).startswith(prefixes)]


# The scene layer is drawn larger than its groups. Anchors below are given in pixels of the hero picture.
zoom = scene['ks']['s']['k'][0] / 100
origin = scene['ks']['a']['k'][:2]
offset = scene['ks']['p']['k'][:2]


def place(items, anchor, at, scale=1.0, flip=False, local=False):
    """Moves a set of groups so that the point `anchor` of the hero picture lands on `at`."""
    if not local:
        anchor = [origin[i] + (anchor[i] - offset[i]) / zoom for i in (0, 1)]
    size = 100 * scale * zoom
    transform = {'ty': 'tr', 'a': still(list(anchor)), 'p': still(list(at)),
                 's': still([-size if flip else size, size]), 'r': still(0), 'o': still(100)}
    return {'ty': 'gr', 'it': [*items, transform]}


def rect(x, y, width, height, colour, radius=0):
    return {'ty': 'gr', 'it': [
        {'ty': 'rc', 'd': 1, 'p': still([x + width / 2, y + height / 2]), 's': still([width, height]), 'r': still(radius)},
        {'ty': 'fl', 'c': still(colour), 'o': still(100), 'r': 1},
        {'ty': 'tr', 'a': still([0, 0]), 'p': still([0, 0]), 's': still([100, 100]), 'r': still(0), 'o': still(100)},
    ]}


def paint(group, kind):
    """The first fill or stroke colour found inside a group."""
    for item in group['it']:
        if item['ty'] == kind:
            return item['c']['k']
        if item['ty'] == 'gr':
            found = paint(item, kind)
            if found:
                return found
    return None


WALL = paint(groups[187], 'fl')
TILE = paint(groups[186], 'st')
RAIL = paint(groups[94]['it'][1], 'fl')
RAIL_LIGHT = [1, 1, 1]


def wall(width, height, tile=120):
    lines = [rect(x, 0, 4, height, TILE) for x in range(60, width, tile)]
    lines += [rect(0, y, width, 4, TILE) for y in range(40, height, tile)]
    return [*lines, rect(0, 0, width, height, WALL)]


def save(name, width, height, items):
    animation = copy.deepcopy(hero)
    layer = copy.deepcopy(scene)
    layer['shapes'] = items
    layer['ks']['p'] = still([0, 0])
    layer['ks']['a'] = still([0, 0])
    layer['ks']['s'] = still([100, 100])
    animation.update({'w': width, 'h': height, 'layers': [layer], 'assets': []})
    info = copy.deepcopy(manifest)
    info['animations'] = [{'id': 'animation'}]
    with zipfile.ZipFile(folder / f'lab-{name}.lottie', 'w', zipfile.ZIP_DEFLATED) as target:
        target.writestr('manifest.json', json.dumps(info))
        target.writestr('a/animation.json', json.dumps(animation, separators=(',', ':')))


# Four separate pieces of the lab's desk: the growth chart, the shelf of chemicals, the valve and the lamp.
save('chart', 300, 460, [place(pick(*range(163, 172)), (330, 336), (150, 230), 1.4), *wall(300, 460)])
save('shelf', 460, 460, [place(pick(*range(132, 163)), (1038, 484), (230, 232), 1.25), *wall(460, 460)])
save('valve', 320, 220, [place(pick(*range(175, 186)), (40, 301), (150, 112), 1.45), *wall(320, 220)])
save('lamp', 320, 220, [place(pick(131), (556, 66), (160, 72), 1.25), *wall(320, 220)])

# A close-up of the baths: the liquid, its bubbles, and the part being dipped.
bath = [*named('tank0-front', 'tank1-front', 'tank2-front'), *pick(*range(5, 29)), {'ty': 'gr', 'it': [*named('carrier', 'cable'), {'ty': 'tr', 'a': still([0, 0]), 'p': still([0, -75]), 's': still([100, 100]), 'r': still(0), 'o': still(100)}]},
        *pick(*range(37, 49)), *named('b0-', 'b1-', 'b2-', 'foam'), *named('anodes'), *named('tank0-back', 'tank1-back', 'tank2-back')]
scale = 1443 / 850
save('bath', 1443, 276, [place(bath, (12, 952), (0, 0), scale), *wall(1443, 276)])

# The rectifier laid out in a row: chart, ammeter, control knob and pilot lamps.
save('power', 1443, 276, [
    place(pick(*range(163, 172)), (330, 335), (190, 140), 1.15),
    place(pick(*range(111, 116)), (1037, 845), (590, 138), 1.55),
    place(pick(*range(108, 111)), (966, 930), (910, 148), 1.85),
    place(pick(*range(116, 120)), (994, 719), (1220, 84), 1.35),
    place(pick(*range(125, 128)), (1032, 1135), (1220, 176), 1.0),
    rect(1080, 100, 280, 20, [0.839, 0.157, 0.227]),
    rect(1080, 44, 280, 76, [0.839, 0.157, 0.227], 24),
    rect(1080, 44, 280, 188, [0.165, 0.184, 0.365], 24),
    *wall(1443, 276),
])

# Plated parts hanging from the rail, swinging in turn.
swing = [g for g in groups[35]['it'] if g['ty'] == 'gr']
parts = [place(copy.deepcopy(swing), (0, 0), (x, y), 1.15, flip=i % 2 == 1, local=True)
         for i, (x, y) in enumerate([(150, 40), (435, 70), (722, 40), (1008, 70), (1293, 40)])]
save('parts', 1443, 276, [rect(0, 36, 1443, 5, RAIL_LIGHT), rect(0, 34, 1443, 22, RAIL), *parts, *wall(1443, 276)])
