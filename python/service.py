from .store import AlphaStore

def read_value(key):
    return AlphaStore().load(key)
