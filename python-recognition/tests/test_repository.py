from services.repository import load_all_embeddings


database = load_all_embeddings()

print("=" * 40)
print("Repository Test")
print("=" * 40)

print(type(database))
print(len(database))

for employee_code in database:

    print(employee_code)

print("=" * 40)