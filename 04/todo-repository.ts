export type Todo = {
  id: number;
  title: string;
  completed: boolean;
};

export class TodoRepository {
  private _todos: Map<number, Todo>;
  private _id: number;

  public constructor(initialTodos: Todo[] = []) {
    this._todos = new Map(initialTodos.map((todo) => [todo.id, todo]));
    this._id = 0;
  }

  public create(title: string, completed: boolean = false): Todo {
    const todo: Todo = { id: ++this._id, title, completed };
    this._todos.set(todo.id, todo);
    return todo;
  }

  public readAll(limit: number, offset: number): Todo[] {
    const todos = Array.from(this._todos.values()).slice(
      offset,
      offset + limit,
    );
    return todos;
  }

  public read(id: number): Todo | null {
    const todo = this._todos.get(id);
    if (!todo) return null;
    return todo;
  }

  public update(id: number, title: string, completed: boolean): Todo | null {
    const todo = this._todos.get(id);
    if (!todo) return null;
    todo.title = title;
    todo.completed = completed;
    return todo;
  }

  public delete(id: number): Todo | null {
    const todo = this._todos.get(id);
    if (!todo) return null;
    this._todos.delete(id);
    return todo;
  }
}
