import json

def merge_json_translations(existing_path, updates_path, output_path=None):
    # Загрузка основного и обновлённого файлов
    with open(existing_path, 'r', encoding='utf-8') as f:
        existing = json.load(f)

    with open(updates_path, 'r', encoding='utf-8') as f:
        updates = json.load(f)

    # Слияние по каждому языку
    for lang in updates:
        if lang not in existing:
            existing[lang] = {}
        # Обновляем или добавляем ключи
        existing[lang].update(updates[lang])

    # Определение пути вывода
    output_file = output_path or existing_path

    # Сохранение результата
    with open(output_file, 'w', encoding='utf-8') as f:
        json.dump(existing, f, ensure_ascii=False, indent=2)

    print(f"Файл успешно обновлён: {output_file}")


# Пример использования:
if __name__ == "__main__":
    merge_json_translations(
        existing_path="languages.json",   # основной файл
        updates_path="add-lang.json",     # файл с новыми строками
        output_path="merged.json"        # выходной файл (можно опустить → перезапишет 1)
    )