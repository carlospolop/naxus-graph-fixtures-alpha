package service
import "example.com/naxus/alpha/store"
func Read(key string) string { return store.Load(key) }
