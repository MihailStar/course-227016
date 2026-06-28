// 1
import express, {
  type NextFunction,
  type Request,
  type Response,
} from 'express';
import swaggerJsdoc from 'swagger-jsdoc';
import swaggerUi from 'swagger-ui-express';
import { NotFoundException, ValidationException } from './api-exception.ts';
import { type ApiResponse } from './api-response.ts';
import { TodoRepository, type Todo } from './todo-repository.ts';

const todoRepository = new TodoRepository();

const app = express();
const port = 3000;

app.use(
  '/api-docs',
  swaggerUi.serve,
  swaggerUi.setup(
    swaggerJsdoc({
      definition: {
        openapi: '3.0.0',
        info: { title: 'Todos', version: '1.0.0' },
      },
      apis: [import.meta.filename],
    }),
  ),
);

app.use(express.json());

/**
 * @swagger
 * /todos:
 *   post:
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             type: object
 *             required:
 *               - title
 *             properties:
 *               title:
 *                 type: string
 *     responses:
 *       201:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: object
 *                   properties:
 *                     id:
 *                       type: number
 *                     title:
 *                       type: string
 *                     completed:
 *                       type: boolean
 *       400:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: "null"
 */
app.post(
  '/todos',
  (
    req: Request<{}, {}, { title: string }, {}>,
    res: Response<ApiResponse<Todo>>,
  ) => {
    if (!req.body) throw new ValidationException();
    if (typeof req.body.title !== 'string') throw new ValidationException();
    const todo = todoRepository.create(req.body.title, false);

    res.status(201);
    res.json({ data: todo });
  },
);

/**
 * @swagger
 * /todos:
 *   get:
 *     parameters:
 *       - in: query
 *         name: limit
 *         schema:
 *           type: string
 *           default: "10"
 *       - in: query
 *         name: offset
 *         schema:
 *           type: string
 *           default: "0"
 *     responses:
 *       200:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: array
 *                   items:
 *                     type: object
 *                     properties:
 *                       id:
 *                         type: number
 *                       title:
 *                         type: string
 *                       completed:
 *                         type: boolean
 */
app.get(
  '/todos',
  (
    req: Request<{}, {}, {}, { limit?: string; offset?: string }>,
    res: Response<ApiResponse<Todo[]>>,
  ) => {
    const todos = todoRepository.readAll(
      +(req.query.limit ?? '10'),
      +(req.query.offset ?? '0'),
    );

    res.status(200);
    res.json({ data: todos });
  },
);

/**
 * @swagger
 * /todos/{id}:
 *   get:
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: string
 *     responses:
 *       200:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: object
 *                   properties:
 *                     id:
 *                       type: number
 *                     title:
 *                       type: string
 *                     completed:
 *                       type: boolean
 *       404:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: "null"
 */
app.get(
  '/todos/:id',
  (
    req: Request<{ id: string }, {}, {}, {}>,
    res: Response<ApiResponse<Todo>>,
  ) => {
    const todo = todoRepository.read(+req.params.id);
    if (!todo) throw new NotFoundException();

    res.status(200);
    res.json({ data: todo });
  },
);

/**
 * @swagger
 * /todos/{id}:
 *   put:
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: string
 *     requestBody:
 *       required: true
 *       content:
 *         application/json:
 *           schema:
 *             type: object
 *             required:
 *               - title
 *               - completed
 *             properties:
 *               title:
 *                 type: string
 *               completed:
 *                 type: boolean
 *     responses:
 *       200:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: object
 *                   properties:
 *                     id:
 *                       type: number
 *                     title:
 *                       type: string
 *                     completed:
 *                       type: boolean
 *       400:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: "null"
 *       404:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: "null"
 */
app.put(
  '/todos/:id',
  (
    req: Request<{ id: string }, {}, { title: string; completed: boolean }, {}>,
    res: Response<ApiResponse<Todo>>,
  ) => {
    if (!req.body) throw new ValidationException();
    if (typeof req.body.title !== 'string') throw new ValidationException();
    if (typeof req.body.completed !== 'boolean')
      throw new ValidationException();
    const todo = todoRepository.update(
      +req.params.id,
      req.body.title,
      req.body.completed,
    );
    if (!todo) throw new NotFoundException();

    res.status(200);
    res.json({ data: todo });
  },
);

/**
 * @swagger
 * /todos/{id}:
 *   delete:
 *     parameters:
 *       - in: path
 *         name: id
 *         required: true
 *         schema:
 *           type: string
 *     responses:
 *       200:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: object
 *                   properties:
 *                     id:
 *                       type: number
 *                     title:
 *                       type: string
 *                     completed:
 *                       type: boolean
 *       404:
 *         content:
 *           application/json:
 *             schema:
 *               type: object
 *               properties:
 *                 data:
 *                   type: "null"
 */
app.delete(
  '/todos/:id',
  (
    req: Request<{ id: string }, {}, {}, {}>,
    res: Response<ApiResponse<Todo>>,
  ) => {
    const todo = todoRepository.delete(+req.params.id);
    if (!todo) throw new NotFoundException();

    res.status(200);
    res.json({ data: todo });
  },
);

app.use((_req: Request<{}, {}, {}, {}>, _res: Response<{}>) => {
  throw new NotFoundException();
});

app.use(
  (
    reason: Error,
    _req: Request<{}, {}, {}, {}>,
    res: Response<ApiResponse<Todo>>,
    _next: NextFunction,
  ) => {
    res.status(500);
    if (reason instanceof ValidationException) res.status(400);
    if (reason instanceof NotFoundException) res.status(404);
    res.json({ data: null });
  },
);

const server = app.listen(port, () => {
  console.log(`✓ http://localhost:${port}/api-docs`);
});

process.on('SIGINT', () => {
  server.close(() => {
    process.exit(0);
  });
});

process.on('SIGTERM', () => {
  server.close(() => {
    process.exit(0);
  });
});
